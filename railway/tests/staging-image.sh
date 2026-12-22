#!/usr/bin/env bash
# GitHub-hosted Linux runner only. Never run against existing containers or databases.
set -euo pipefail
[[ ${GITHUB_ACTIONS:-} == true && ${GITHUB_REPOSITORY:-} == 7eaur/linksoft && ${GITHUB_REF:-} == refs/heads/work/arabic-first-maintenance ]]
umask 077
work=$(mktemp -d)
exec 3>&1
exec >"$work/private.log" 2>&1
prefix="bil30-${GITHUB_RUN_ID:?}-${GITHUB_RUN_ATTEMPT:?}"
network="$prefix-net"
volume="$prefix-volume"
image="$prefix-app"
db="$prefix-db"
web="$prefix-web"
source="$prefix-source"
step=setup
cleanup() {
    rc=$?
    docker rm -f "$web" "$db" "$source" >/dev/null 2>&1 || true
    docker volume rm "$volume" >/dev/null 2>&1 || true
    docker network rm "$network" >/dev/null 2>&1 || true
    docker image rm "$image" >/dev/null 2>&1 || true
    rm -rf "$work"
    if ((rc)); then printf 'FAILED: %s\n' "$step" >&3; fi
}
trap cleanup EXIT
echo 'Building application image on isolated runner.' >&3
step=image-build
docker build -t "$image" . >"$work/build.log" 2>&1
echo 'PASS: Dockerfile build.' >&3
step=prepare
docker pull mariadb:11.8 >"$work/pull.log" 2>&1
npm install --prefix "$work/node" --no-audit --no-fund playwright-core@1.51.1 >"$work/npm.log" 2>&1
export NODE_PATH="$work/node/node_modules"
export BIL30_CHROME="$(command -v google-chrome)"
export LINKSOFT_IMAGE_TEST_PASSWORD="$(openssl rand -hex 24)"
dbpass="$(openssl rand -hex 24)"
key="$(openssl rand -base64 32)"
cat >"$work/app.env" <<EOF
APP_ENV=testing
APP_KEY=base64:$key
APP_DEBUG=false
APP_URL=http://192.168.238.10:8080
DB_CONNECTION=mysql
DB_HOST=bil30-db
DB_PORT=3306
DB_DATABASE=linksoft_bilingual_lab
DB_USERNAME=fixture
DB_PASSWORD=$dbpass
SESSION_DRIVER=file
CACHE_DRIVER=file
QUEUE_CONNECTION=database
MAIL_MAILER=log
BROADCAST_DRIVER=log
LOG_CHANNEL=single
FILESYSTEM_DRIVER=local
CAMPAIGN_WORKER_ENABLED=0
LINKSOFT_RUNTIME_PROFILE=staging
LINKSOFT_IMAGE_TEST=synthetic-only
LINKSOFT_IMAGE_TEST_PASSWORD=$LINKSOFT_IMAGE_TEST_PASSWORD
EOF
docker network create --internal --subnet 192.168.238.0/24 "$network" >/dev/null
docker volume create "$volume" >/dev/null
docker run -d --name "$db" --network "$network" --network-alias bil30-db \
    -e MARIADB_ROOT_PASSWORD="$dbpass" -e MARIADB_DATABASE=linksoft_bilingual_lab \
    -e MARIADB_USER=fixture -e MARIADB_PASSWORD="$dbpass" mariadb:11.8 >/dev/null
sql() { docker exec -i -e MYSQL_PWD="$dbpass" "$db" mariadb -uroot "$@"; }
step=synthetic-database
for i in {1..90}; do if sql -N -e 'SELECT 1' >/dev/null 2>&1; then break; fi; sleep 1; done
sql -e 'CREATE DATABASE bil30_source CHARACTER SET utf8mb4; GRANT ALL ON bil30_source.* TO fixture@"%";'
sql bil30_source < project/SQL/install.sql >"$work/import.log" 2>&1
sql bil30_source -e 'UPDATE gateways SET status=0; UPDATE payout_methods SET is_active=0; UPDATE basic_controls SET email_notification=0,sms_notification=0,push_notification=0,in_app_notification=0;'
docker run --rm --name "$source" --network "$network" --env-file "$work/app.env" -e DB_DATABASE=bil30_source \
    --entrypoint bash "$image" -ec 'cd /app; paths=(); for f in database/migrations/2026_*.php; do paths+=("--path=$f"); done; php artisan migrate --force "${paths[@]}"' >"$work/migrate.log" 2>&1
docker exec -e MYSQL_PWD="$dbpass" "$db" mariadb-dump -uroot --single-transaction --quick --no-tablespaces bil30_source >"$work/restore.sql" 2>"$work/dump.log"
test -s "$work/restore.sql"
sql linksoft_bilingual_lab <"$work/restore.sql" >"$work/restore.log" 2>&1
echo 'PASS: migrated synthetic database restored.' >&3
step=mount-rejection
if timeout 30 docker run --rm --name "$source" --network "$network" --env-file "$work/app.env" "$image" >"$work/no-volume.log" 2>&1; then exit 1; fi
grep -q 'Staging requires an app volume mounted' "$work/no-volume.log"
echo 'PASS: missing mount rejected.' >&3
step=volume-restore
# Generate valid fixture PNG via the image's GD; no bundled assets or real uploads.
docker run --rm --network none --entrypoint php "$image" -r '$im=imagecreatetruecolor(180,200); imagefill($im,0,0,imagecolorallocate($im,23,91,151)); imagepng($im);' >"$work/fixture.png"
docker run --rm --network none -v "$volume:/data" --entrypoint sh "$image" -ec 'mkdir -p /data/uploads; chown www-data:www-data /data/uploads'
docker run --rm -i --network none -v "$volume:/data" --entrypoint sh "$image" -ec 'cat > /data/uploads/restored.png' <"$work/fixture.png"
boot() {
    docker run -d --name "$web" --network "$network" --env-file "$work/app.env" --ip 192.168.238.10 \
        -v "$volume:/data" "$image" >/dev/null
    for i in {1..90}; do
        if curl --noproxy '*' -fsS --max-time 4 http://192.168.238.10:8080/healthz >"$work/health" 2>/dev/null; then return; fi
        sleep 1
    done
    return 1
}
check() {
    local root=http://192.168.238.10:8080
    curl --noproxy '*' -fsS "$root/" >"$work/ar.html"
    grep -q 'lang="ar".*dir="rtl"' "$work/ar.html"
    curl --noproxy '*' -fsSL -e "$root/" "$root/language/en" >"$work/en.html"
    grep -q 'lang="en".*dir="ltr"' "$work/en.html"
    curl --noproxy '*' -fsS "$root/assets/upload/restored.png" >"$work/read.png"
    cmp "$work/fixture.png" "$work/read.png"
    [[ $(curl --noproxy '*' -sS -o /dev/null -w '%{http_code}' "$root/assets/upload/missing.png") == 404 ]]
}
step=initial-apache
boot
check
echo 'PASS: Apache cold boot, AR/EN, restored and missing images.' >&3
step=admin-fixture
docker exec -i "$web" sh -c 'cat > /tmp/staging-image-fixture.php' <railway/tests/staging-image-fixture.php
docker exec "$web" php /tmp/staging-image-fixture.php >"$work/fixture.json" 2>"$work/php-fixture.log"
step=admin-upload
export BIL30_FIXTURE="$work/fixture.json" BIL30_PNG="$work/fixture.png"
node railway/tests/staging-image-upload.cjs >"$work/browser.log" 2>&1
docker exec "$web" php /tmp/staging-image-fixture.php read >"$work/upload.json" 2>"$work/php-read.log"
asset="$(python3 -c 'import json,sys; print(json.load(open(sys.argv[1]))["path"])' "$work/upload.json")"
hash="$(python3 -c 'import json,sys; print(json.load(open(sys.argv[1]))["hash"])' "$work/upload.json")"
curl --noproxy '*' -fsS "http://192.168.238.10:8080$asset" >"$work/new.webp"
[[ $(sha256sum "$work/new.webp" | cut -d' ' -f1) == "$hash" ]]
echo 'PASS: admin upload served as stored WebP; database reference verified.' >&3
step=replacement
docker rm -f "$web" >/dev/null
boot
check
curl --noproxy '*' -fsS "http://192.168.238.10:8080$asset" >"$work/replaced.webp"
cmp "$work/new.webp" "$work/replaced.webp"
docker exec -i "$web" sh -c 'cat > /tmp/staging-image-fixture.php' <railway/tests/staging-image-fixture.php
docker exec "$web" php /tmp/staging-image-fixture.php read >"$work/replaced.json" 2>"$work/php-replaced.log"
cmp "$work/upload.json" "$work/replaced.json"
echo 'PASS: replacement container preserved both images, database reference, AR/EN and missing-file 404.' >&3
