#!/bin/sh
set -eu
root=$(CDPATH= cd -- "$(dirname "$0")/.." && pwd)
work=$(mktemp -d)
trap 'rm -rf -- "$work"' EXIT
export LINKSOFT_DATA_DIR="$work" DEMO_SETUP_RELEASE='inherited-fixture-release'
unset DEMO_ADMIN_PASSWORD_HASH || :
# A fresh restored disk with old demo variables must not trigger use of a demo password,
# create a demo backup, transfer assets, or run any seeder.
for profile in standard staging; do
    LINKSOFT_RUNTIME_PROFILE=$profile sh -ec '. "$1"' sh "$root/demo-setup.sh"
    test -z "$(ls -A "$work")"
done
LINKSOFT_RUNTIME_PROFILE=demo sh -ec '
    touch "$LINKSOFT_DATA_DIR/.demo-setup-$DEMO_SETUP_RELEASE"
    . "$1"
' sh "$root/demo-setup.sh" | grep -q 'Demo setup already applied'
# Demo requires an explicit profile and still fails fast without its own credential on a clean disk.
rm -- "$work/.demo-setup-$DEMO_SETUP_RELEASE"
if LINKSOFT_RUNTIME_PROFILE=demo sh -ec '. "$1"' sh "$root/demo-setup.sh" 2>"$work/expected-error"; then
    echo 'Expected fresh demo run without credential to fail' >&2
    exit 1
fi
grep -q 'DEMO_ADMIN_PASSWORD_HASH' "$work/expected-error"
echo 'PASS: unsafe inherited demo variables ignored; explicit demo marker honored.'
