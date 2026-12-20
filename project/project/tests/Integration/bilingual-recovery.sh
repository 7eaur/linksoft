#!/usr/bin/env bash
# Run from a disposable, bootstrapped Laravel app with a synthetic APP_KEY.
set -euo pipefail
: "${LINKSOFT_LAB_PHP:?}" "${LINKSOFT_MARIADB_BASE:?}" "${LINKSOFT_MARIADB_DUMP:?}" "${LINKSOFT_INSTALL_SQL:?}"
[[ ${APP_ENV:-} == testing ]]
[[ -f artisan && -f vendor/autoload.php && ! -f bootstrap/cache/config.php ]]
umask 077
work=$(mktemp -d)
source_pid=
restore_pid=
web_pid=
cleanup() {
    for pid in "$web_pid" "$source_pid" "$restore_pid"; do
        if [[ -n "$pid" ]]; then kill "$pid" 2>/dev/null || true; wait "$pid" 2>/dev/null || true; fi
    done
    rm -rf -- "$work"
}
trap cleanup EXIT

export DB_CONNECTION=mysql DB_DATABASE=linksoft_bilingual_lab DB_HOST=127.0.0.1 DB_USERNAME=root DB_PASSWORD=
export APP_URL=http://127.0.0.1:38082 CACHE_DRIVER=array QUEUE_CONNECTION=database MAIL_MAILER=log LOG_CHANNEL=single
mysql() {
    local port=$1; shift
    "$LINKSOFT_MARIADB_BASE/bin/mariadb" --no-defaults --protocol=TCP --disable-ssl -h127.0.0.1 -P"$port" -uroot "$@"
}
start_db() {
    local port=$1 dir="$work/db.$1" var=$2
    mkdir -p "$dir"
    "$LINKSOFT_MARIADB_BASE/bin/mariadb-install-db" --no-defaults --basedir="$LINKSOFT_MARIADB_BASE" \
        --datadir="$dir" --auth-root-authentication-method=normal --skip-test-db >"$work/init.$port.log" 2>&1
    "$LINKSOFT_MARIADB_BASE/sbin/mariadbd" --no-defaults --basedir="$LINKSOFT_MARIADB_BASE" \
        --datadir="$dir" --socket= --bind-address=127.0.0.1 --port="$port" \
        --tmpdir="$dir" --pid-file="$dir/mysql.pid" >"$work/server.$port.log" 2>&1 &
    printf -v "$var" '%s' "$!"
    for attempt in {1..60}; do
        if [[ -s "$dir/mysql.pid" ]] && mysql "$port" -e 'SELECT 1' >/dev/null 2>&1; then return; fi
        sleep .2
    done
    cat "$work/server.$port.log" >&2
    return 1
}
dump() {
    "$LINKSOFT_MARIADB_DUMP" --no-defaults --protocol=TCP --disable-ssl -h127.0.0.1 -P"$1" -uroot \
        --single-transaction --quick --no-tablespaces --skip-comments --order-by-primary "$2"
}

start_db 33326 source_pid
start_db 33327 restore_pid
mysql 33326 -e 'CREATE DATABASE linksoft_bilingual_lab CHARACTER SET utf8mb4'
mysql 33327 -e 'CREATE DATABASE linksoft_bilingual_lab CHARACTER SET utf8mb4; CREATE DATABASE bil27_baseline CHARACTER SET utf8mb4'
mysql 33326 "$DB_DATABASE" < "$LINKSOFT_INSTALL_SQL"
mysql 33326 "$DB_DATABASE" -e 'UPDATE gateways SET status=0; UPDATE payout_methods SET is_active=0; UPDATE basic_controls SET email_notification=0,sms_notification=0,push_notification=0,in_app_notification=0;'
baseline=(
    database/migrations/2026_11_28_000000_enable_arabic_locale.php
    database/migrations/2026_11_29_000000_create_language_catalog_overrides.php
    database/migrations/2026_11_29_010000_add_arabic_store_content.php
    database/migrations/2026_12_02_020000_update_store_name_and_logo.php
)
args=()
for file in "${baseline[@]}"; do args+=("--path=$file"); done
DB_PORT=33326 "$LINKSOFT_LAB_PHP" artisan migrate --force "${args[@]}"
dump 33326 "$DB_DATABASE" > "$work/baseline.sql"
mysql 33327 bil27_baseline < "$work/baseline.sql"
dump 33327 bil27_baseline > "$work/baseline-restored.sql"
cmp "$work/baseline.sql" "$work/baseline-restored.sql"
echo 'Pre-upgrade logical backup restored with byte-identical re-export.'
if [[ -n \${LINKSOFT_RAILWAY_DIR:-} ]]; then
    . "$LINKSOFT_RAILWAY_DIR/staging-db-check.sh"
    mysql_cmd() { mysql 33327 bil27_baseline "$@"; }
    if linksoft_verify_staging_db "$LINKSOFT_RAILWAY_DIR/staging-migrations.txt" 0 >"$work/empty-check.log" 2>&1; then
        echo 'Staging incorrectly accepted an empty schema.' >&2; exit 1
    fi
    grep -q 'empty or incomplete' "$work/empty-check.log"
    if linksoft_verify_staging_db "$LINKSOFT_RAILWAY_DIR/staging-migrations.txt" 59 >"$work/missing-check.log" 2>&1; then
        echo 'Staging incorrectly accepted the pre-upgrade schema.' >&2; exit 1
    fi
    grep -q 'Staging migration missing:' "$work/missing-check.log"
    echo 'Staging rejected empty and pre-upgrade schemas.'
fi

args=()
for file in database/migrations/2026_*.php; do args+=("--path=$file"); done
DB_PORT=33326 "$LINKSOFT_LAB_PHP" artisan migrate --force "${args[@]}"
DB_PORT=33326 "$LINKSOFT_LAB_PHP" tests/Integration/bilingual-restored-mail-fixture.php
dump 33326 "$DB_DATABASE" > "$work/after.sql"
mysql 33327 "$DB_DATABASE" < "$work/after.sql"
dump 33327 "$DB_DATABASE" > "$work/after-restored.sql"
cmp "$work/after.sql" "$work/after-restored.sql"
echo 'Post-upgrade backup restored with byte-identical re-export.'
if [[ -n \${LINKSOFT_RAILWAY_DIR:-} ]]; then
    mysql_cmd() { mysql 33327 "$DB_DATABASE" "$@"; }
    table_count=$(mysql_cmd -N -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
    linksoft_verify_staging_db "$LINKSOFT_RAILWAY_DIR/staging-migrations.txt" "$table_count"
    linksoft_verify_staging_db "$LINKSOFT_RAILWAY_DIR/staging-migrations.txt" "$table_count"
    dump 33327 "$DB_DATABASE" > "$work/after-guards.sql"
    cmp "$work/after.sql" "$work/after-guards.sql"
    echo 'Repeated staging preflight left the restored database unchanged.'


    mkdir -p "$work/source-volume/uploads" "$work/restored-volume"
    printf %s 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAACklEQVR4nGNgAAIAAAUAAXpeqz8AAAAASUVORK5CYII=' \
        | base64 -d > "$work/source-volume/uploads/sample.png"
    tar -C "$work/source-volume" -cf "$work/volume.tar" uploads
    tar -C "$work/restored-volume" -xf "$work/volume.tar"
    . "$LINKSOFT_RAILWAY_DIR/staging-volume.sh"
    for boot in initial replacement; do
        linksoft_prepare_staging_volume "$work/restored-volume"
        public="$work/web-$boot"
        mkdir -p "$public/assets"
        ln -s "$work/restored-volume/uploads" "$public/assets/upload"
        printf '<?php require "%s/index.php";\n' "$PWD" > "$public/index.php"
        DB_PORT=33327 APP_URL=http://127.0.0.1:38083 "$LINKSOFT_LAB_PHP" -d allow_url_fopen=0 \
            -S 127.0.0.1:38083 -t "$public" >"$work/web-$boot.log" 2>&1 &
        web_pid=$!
        for attempt in {1..30}; do
            if curl --noproxy '*' -fsS http://127.0.0.1:38083/ -o "$work/$boot-ar.html" 2>/dev/null; then break; fi
            sleep .25
        done
        grep -q 'lang="ar".*dir="rtl"' "$work/$boot-ar.html"
        curl --noproxy '*' -fsSL -e http://127.0.0.1:38083/ http://127.0.0.1:38083/language/en -o "$work/$boot-en.html"
        grep -q 'lang="en".*dir="ltr"' "$work/$boot-en.html"
        curl --noproxy '*' -fsS http://127.0.0.1:38083/assets/upload/sample.png -o "$work/$boot.png"
        test "$(curl --noproxy '*' -sS -o /dev/null -w '%{http_code}' http://127.0.0.1:38083/assets/upload/missing.png)" = 404
        cmp "$work/$boot.png" "$work/source-volume/uploads/sample.png"
        diff -r "$work/source-volume/uploads" "$work/restored-volume/uploads"
        kill "$web_pid"
        wait "$web_pid" || true
        web_pid=
    done
    echo 'Both PHP processes served AR/EN and identical restored uploads; missing upload remained absent.'
fi

# Point the real worker at the restored database, never an external mail transport.
log=storage/logs/laravel.log
offset=0
if [[ -f "$log" ]]; then offset=$(wc -c < "$log"); fi
DB_PORT=33327 "$LINKSOFT_LAB_PHP" artisan queue:work database --queue=bil27-local-mail --stop-when-empty --tries=1 --timeout=30
DB_PORT=33327 "$LINKSOFT_LAB_PHP" tests/Integration/bilingual-restored-mail-fixture.php processed
python3 - "$log" "$offset" <<'PY'
import re, sys
from email import policy
from email.parser import BytesParser
with open(sys.argv[1], "rb") as log:
    log.seek(int(sys.argv[2]))
    raw = log.read()
messages = re.split(rb"(?m)^\[[^\n]+\] testing\.DEBUG: ", raw)[1:]
assert len(messages) == 2, (len(messages), raw[:120])
expected = [
    ("ar", "rtl", "إشعار اختبار BIL27-AR", "تم تسجيل الطلب التجريبي BIL27-AR"),
    ("en", "ltr", "Test notification BIL27-EN", "Synthetic order registered BIL27-EN"),
]
parsed = [BytesParser(policy=policy.default).parsebytes(message) for message in messages]
for locale, direction, subject, text in expected:
    address = f"fixture-bil27-{locale}@example.test"
    mailed = [message for message in parsed if message["To"].addresses[0].addr_spec == address]
    assert len(mailed) == 1
    [message] = mailed
    assert str(message["Subject"]) == subject, str(message["Subject"])
    html = message.get_body(preferencelist=("html",)).get_content()
    assert f'lang="{locale}" dir="{direction}"' in html and text in html, html
    assert "[[order]]" not in html and "{{order}}" not in html
print("Two restored jobs produced correct recipient-localized MIME messages in the log sink.")
PY
