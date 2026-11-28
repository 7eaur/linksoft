#!/bin/sh
set -eu
cd /app
: "${DB_HOST:?}" "${DB_DATABASE:?}" "${DB_USERNAME:?}" "${DB_PASSWORD:?}" "${APP_KEY:?}" "${INITIAL_ADMIN_PASSWORD:?}"
export MYSQL_PWD="$DB_PASSWORD"
mysql_cmd() { mysql --protocol=TCP -h "$DB_HOST" -P "${DB_PORT:-3306}" -u "$DB_USERNAME" "$DB_DATABASE" "$@"; }
i=0
until mysql_cmd -N -e 'SELECT 1' >/dev/null 2>&1; do
  i=$((i+1)); [ "$i" -lt 60 ] || { echo "Database connection timeout"; exit 1; }; sleep 2
done
tables=$(mysql_cmd -N -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
if [ "$tables" = "0" ]; then
  mysql_cmd < /opt/linksoft/install.sql
  php -r '$pdo=new PDO("mysql:host=".getenv("DB_HOST").";port=".getenv("DB_PORT").";dbname=".getenv("DB_DATABASE"),getenv("DB_USERNAME"),getenv("DB_PASSWORD"),[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]); $pdo->prepare("UPDATE admins SET password=?, remember_token=NULL")->execute([password_hash(getenv("INITIAL_ADMIN_PASSWORD"), PASSWORD_BCRYPT)]); $pdo->exec("UPDATE gateways SET status=0"); $pdo->exec("UPDATE payout_methods SET is_active=0"); $pdo->exec("UPDATE basic_controls SET registration=0,push_notification=0,email_notification=0,sms_notification=0");'
  echo "Initial database imported; demo admin passwords reset and external payments disabled."
fi
tables=$(mysql_cmd -N -e 'SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE()')
[ "$tables" -ge 59 ] || { echo "Database incomplete; refusing to serve"; exit 1; }
echo "Database tables: $tables"
unset MYSQL_PWD
if [ -d /data ]; then
  mkdir -p /data/uploads /data/storage
  if [ ! -e /data/.seeded ]; then
    cp -an /opt/linksoft/upload-seed/. /data/uploads/
    cp -an /app/storage/. /data/storage/
    touch /data/.seeded
  fi
  if [ ! -e /data/.demo-cache-purged ]; then
    # Earlier seeding copied the vendor's demo cache/sessions (stale categories, "Live Streaming (4)" etc.) into the volume.
    rm -rf /data/storage/framework/cache/data /data/storage/framework/cache/facade-*.php /data/storage/framework/cache/laravel-excel /data/storage/framework/views/*.php /data/storage/logs/laravel-2025-*.log /data/storage/main-cedar-391910-cd7c5ebfdd8b.json
    rm -f /data/storage/framework/sessions/6DjncjDLNEPx7ocpUIMONIqpWCSvMF3YZbYPAnoJ /data/storage/framework/sessions/PwLIGEWZqs00ZvA3rHJSKXRu1DSbRnNy0D7sqdbL /data/storage/framework/sessions/Qe0FXQ4nHYhCL0wlkvVuRyg64FCGOD1biaLlGPmx
    touch /data/.demo-cache-purged
  fi
  rm -rf /app/assets/upload /app/storage
  ln -s /data/uploads /app/assets/upload
  ln -s /data/storage /app/storage
  chown -R www-data:www-data /data/uploads /data/storage
fi
mkdir -p /app/storage/framework/cache/data /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs
chown -R www-data:www-data /app/storage/ /app/bootstrap/cache
sed -i 's/^Listen 80$/Listen 8080/' /etc/apache2/ports.conf
rm -f /etc/apache2/mods-enabled/mpm_event.* /etc/apache2/mods-enabled/mpm_worker.*
[ -e /etc/apache2/mods-enabled/mpm_prefork.load ] || a2enmod mpm_prefork >/dev/null
echo "Apache MPMs enabled: $(ls /etc/apache2/mods-enabled | grep '^mpm_.*load' | tr '\n' ' ')"
grep -rIl 'LoadModule mpm_' /etc/apache2 2>/dev/null | tr '\n' ' '; echo
apache2ctl -t
exec apache2-foreground
