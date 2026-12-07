#!/usr/bin/env bash
set -euo pipefail
project=$(cd "$(dirname "$0")/.." && pwd)
test -f "$project/.android-env" || { echo "Run android/tools/install-toolchain.sh first." >&2; exit 1; }
source "$project/.android-env"
headless=()
if [ "${1:-}" = "--headless" ]; then
    headless=(-no-window)
    shift
fi
acceleration=(-accel off)
if [ -r /dev/kvm ] && [ -w /dev/kvm ]; then
    acceleration=(-accel on)
else
    export ANDROID_I_WANT_MY_TCG=yes
fi
exec "$ANDROID_HOME/emulator/emulator" -avd ClientQ \
    "${acceleration[@]}" "${headless[@]}" -gpu swiftshader -no-snapshot \
    -no-audio -no-boot-anim -cores 2 -memory 2048 "$@"
