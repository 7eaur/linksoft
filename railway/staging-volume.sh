#!/bin/sh
# A directory can belong to the replaceable container layer. Trust the kernel's mount
# table, not a directory or a platform environment variable alone.
linksoft_require_staging_mount() {
  if [ ! -d "$1" ] || [ -L "$1" ]; then
    echo "Staging requires an app volume mounted at $1." >&2
    return 1
  fi
  if [ -n "${RAILWAY_VOLUME_MOUNT_PATH:-}" ] && [ "$RAILWAY_VOLUME_MOUNT_PATH" != "$1" ]; then
    echo "Railway app volume is not configured at $1." >&2
    return 1
  fi
  if ! awk -v path="$1" '
    $5 == path {
      for (i = 6; i < NF; i++) {
        if ($i != "-") continue
        type = $(i+1)
        found = (type != "tmpfs" && type != "ramfs" && type != "devtmpfs")
        break
      }
    }
    END { exit !found }
  ' "${2:-/proc/self/mountinfo}"; then
    echo "Staging requires a nonvolatile volume mounted exactly at $1." >&2
    return 1
  fi
}

linksoft_prepare_staging_volume() {
  # Only create empty runtime directories. In particular, never fill a gap in
  # restored uploads from the bundled demo assets or copy image sessions/cache.
  mkdir -p "$1/uploads" "$1/storage/framework/cache/data" \
    "$1/storage/framework/sessions" "$1/storage/framework/views" "$1/storage/logs"
}
