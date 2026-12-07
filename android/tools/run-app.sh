#!/usr/bin/env bash
set -euo pipefail
project=$(cd "$(dirname "$0")/.." && pwd)
source "$project/.android-env"
if ! "$ANDROID_HOME/platform-tools/adb" get-state >/dev/null 2>&1; then
    echo "Start the ClientQ emulator, or connect an Android device, first." >&2
    exit 1
fi
if [ "$("$ANDROID_HOME/platform-tools/adb" shell getprop sys.boot_completed | tr -d '\r')" != "1" ]; then
    echo "Android is still booting. Try again after the home screen appears." >&2
    exit 1
fi
bash "$project/tools/run-gradle.sh" assembleDebug
"$ANDROID_HOME/platform-tools/adb" install -r "$project/app/build/outputs/apk/debug/app-debug.apk"
"$ANDROID_HOME/platform-tools/adb" shell am start -n dev.clientq.mobile/.MainActivity
