#!/bin/sh
# Sourced by start.sh after the normal migrations. mysql_cmd and MYSQL_PWD are available.
if [ "${LINKSOFT_RUNTIME_PROFILE:-standard}" = "demo" ] && [ -n "${DEMO_SETUP_RELEASE:-}" ]; then
  case "$DEMO_SETUP_RELEASE" in *[!a-zA-Z0-9._-]*) echo "Invalid demo release identifier"; exit 1;; esac
  demo_data=${LINKSOFT_DATA_DIR:-/data}
  [ -d "$demo_data" ] || { echo "Demo setup requires persistent storage"; exit 1; }
  demo_marker="$demo_data/.demo-setup-$DEMO_SETUP_RELEASE"
  if [ ! -e "$demo_marker" ]; then
    : "${DEMO_ADMIN_PASSWORD_HASH:?}"
    demo_backup_dir="$demo_data/backups/demo-setup"
    mkdir -p "$demo_backup_dir"
    chmod 700 "$demo_backup_dir"
    demo_backup=$(mktemp "$demo_backup_dir/pre-demo-$(date -u +%Y%m%dT%H%M%SZ).XXXXXX")
    chmod 600 "$demo_backup"
    if ! mariadb-dump --protocol=TCP -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" \
      --single-transaction --quick --no-tablespaces "$DB_DATABASE" > "$demo_backup" || [ ! -s "$demo_backup" ]; then
      rm -f "$demo_backup"
      echo "Demo backup failed; setup was not started"
      exit 1
    fi
    mv "$demo_backup" "$demo_backup.sql"
    echo "Pre-demo database backup completed"
    # Preserve existing uploads, and copy the new fixture images into the persistent disk.
    for demo_type in card top-up; do
      mkdir -p "$demo_data/uploads/$demo_type/update-card-demo"
      cp -an "/opt/linksoft/upload-seed/$demo_type/update-card-demo/." "$demo_data/uploads/$demo_type/update-card-demo/"
    done
    php artisan db:seed --class=UpdateCardDemoSeeder --force
    php artisan db:seed --class=UpdateCardMarketingSeeder --force
    php artisan db:seed --class=UpdateCardDemoStockSeeder --force
    php artisan db:seed --class=UpdateCardDemoAdminSeeder --force
    php artisan app:campaign-check
    mysql_cmd -N -e "SELECT CONCAT('Demo available codes: ', COUNT(*)) FROM codes WHERE passcode LIKE 'DEMO-ONLY-%' AND status=1; SELECT CONCAT('Demo admin enabled: ', COUNT(*)) FROM admins WHERE username='admin' AND status=1; SELECT CONCAT('Demo base currency: ', base_currency) FROM basic_controls LIMIT 1; SELECT CONCAT('Demo coupon fixtures: ', COUNT(*)) FROM coupons WHERE code IN ('DEMO10','GAMES15','CARDS02','NEXT20','PAST10','PAUSED5','LIMIT01');"
    chown -R www-data:www-data "$demo_data/uploads" "$demo_data/storage"
    touch "$demo_marker"
    chmod 600 "$demo_marker"
    echo "Demo setup completed; release marker saved"
  else
    echo "Demo setup already applied; inventory and admin password preserved"
  fi
fi
