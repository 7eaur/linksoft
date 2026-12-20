#!/bin/sh
# Use a writable disk-backed workspace (not /tmp or other tmpfs).
set -eu
root=$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)
work=$(mktemp -d "$PWD/linksoft-volume-test.XXXXXX")
trap 'rm -rf -- "$work"' EXIT
mkdir -p "$work/saved/uploads" "$work/data"
printf 'synthetic-restored-upload' > "$work/saved/uploads/restored.txt"
for boot in initial replacement; do
    unshare -Urm sh -ec '
        base=$1
        . "$2"
        if linksoft_require_staging_mount "$base/data" 2>/dev/null; then
            echo "Accepted a directory with no mount" >&2; exit 1
        fi
        mount --bind "$base/saved" "$base/data"
        linksoft_require_staging_mount "$base/data"
        linksoft_prepare_staging_volume "$base/data"
        test "$(find "$base/data/uploads" -type f | wc -l)" -eq 1
        test ! -e "$base/data/.seeded"
        sha256sum "$base/data/uploads/restored.txt"
    ' sh "$work" "$root/staging-volume.sh" > "$work/$boot"
done
cmp "$work/initial" "$work/replacement"
echo 'PASS: exact mount and identical upload across two Linux mount namespaces.'
