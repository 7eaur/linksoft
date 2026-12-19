#!/bin/sh
# Sourced by start.sh. mysql_cmd is the already-selected database connection.
linksoft_verify_staging_db() {
  staging_manifest=$1
  staging_tables=$2
  if [ "$staging_tables" -lt 59 ]; then
    echo "Staging database is empty or incomplete; import the isolated test database first." >&2
    return 1
  fi
  if [ ! -s "$staging_manifest" ]; then
    echo "Staging migration manifest missing or empty." >&2
    return 1
  fi
  staging_migration_table=$(mysql_cmd -N -e "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema=DATABASE() AND table_name='migrations'") || return 1
  if [ "$staging_migration_table" != "1" ]; then
    echo "Staging database must be migrated explicitly before startup." >&2
    return 1
  fi
  staging_applied=$(mysql_cmd -N -e 'SELECT migration FROM migrations') || return 1
  while IFS= read -r staging_migration; do
    if [ -z "$staging_migration" ] || ! printf '%s\n' "$staging_applied" | grep -Fxq -- "$staging_migration"; then
      printf 'Staging migration missing: %s\n' "$staging_migration" >&2
      return 1
    fi
  done < "$staging_manifest"
  echo "Staging migration manifest verified; no startup database changes."
}
