#!/bin/sh
set -eu
root=$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)
work=$(mktemp -d)
trap 'rm -rf -- "$work"' EXIT
# Reproduce the current startup contract in the current shell with a synthetic mount table.
# Run the real helper when present so the first run on BIL-28 fails for the observed reason.
if [ -f "$root/staging-volume.sh" ]; then
    . "$root/staging-volume.sh"
else
    linksoft_require_staging_mount() { [ -d "$1" ]; }
fi
mkdir "$work/data"
printf '10 1 8:1 / / rw - ext4 /dev/root rw\n' > "$work/mountinfo"
if linksoft_require_staging_mount "$work/data" "$work/mountinfo"; then
    echo 'Staging accepted a plain directory without a mounted volume' >&2
    exit 1
fi
printf '11 10 0:1 / %s rw - tmpfs tmpfs rw\n' "$work/data" >> "$work/mountinfo"
if linksoft_require_staging_mount "$work/data" "$work/mountinfo" 2>/dev/null; then
    echo 'Staging accepted a volatile volume' >&2; exit 1
fi
sed -i '$d' "$work/mountinfo"
printf '11 10 8:2 / %s-old rw - ext4 /dev/fixture rw\n' "$work/data" >> "$work/mountinfo"
if linksoft_require_staging_mount "$work/data" "$work/mountinfo" 2>/dev/null; then
    echo 'Staging confused a similarly named mount with the target' >&2; exit 1
fi
printf '12 10 8:2 / %s rw - ext4 /dev/fixture rw\n' "$work/data" >> "$work/mountinfo"
linksoft_require_staging_mount "$work/data" "$work/mountinfo"
if RAILWAY_VOLUME_MOUNT_PATH="$work/wrong" linksoft_require_staging_mount "$work/data" "$work/mountinfo" 2>/dev/null; then
    echo 'Staging accepted a contradictory platform mount path' >&2; exit 1
fi
mkdir -p "$work/data/uploads"
printf 'restored-existing' > "$work/data/uploads/already-restored.png"
cd "$work"
inventory() { find data/uploads -type f -exec sha256sum {} + | sort; }
inventory > before
linksoft_prepare_staging_volume "$work/data"
linksoft_prepare_staging_volume "$work/data"
inventory > after
cmp before after
test ! -e data/.seeded && test ! -e data/.demo-cache-purged
test -d data/storage/framework/views
echo 'PASS: staging requires an exact nonvolatile mount and preserves restored uploads.'
