#!/bin/sh
set -u
cd /app
while :; do
  if php artisan app:campaign-check --no-interaction; then
    echo "Campaign expiry check completed"
  else
    echo "Campaign expiry check failed; retrying in 60 seconds" >&2
  fi
  sleep 60
done
