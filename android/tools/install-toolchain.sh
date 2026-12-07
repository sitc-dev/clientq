#!/usr/bin/env bash
set -euo pipefail
project=$(cd "$(dirname "$0")/.." && pwd)
tools="${CLIENTQ_ANDROID_TOOLS:-$HOME/.local/share/clientq-android}"
export JAVA_HOME="${JAVA_HOME:-/usr/lib/jvm/java-21-openjdk-amd64}"
export ANDROID_HOME="$tools/sdk"
export ANDROID_SDK_ROOT="$ANDROID_HOME"
export GRADLE_HOME="$tools/gradle-8.13"
export PATH="$JAVA_HOME/bin:$ANDROID_HOME/platform-tools:$ANDROID_HOME/emulator:$GRADLE_HOME/bin:$PATH"
test -x "$JAVA_HOME/bin/java" || { echo "Install JDK 21 or set JAVA_HOME to a compatible JDK." >&2; exit 1; }
version=$("$JAVA_HOME/bin/java" -version 2>&1 | sed -n 's/.*version "\([0-9]*\).*/\1/p' | head -1)
test "$version" = 21 || { echo "Set JAVA_HOME to JDK 21 before installing this toolchain." >&2; exit 1; }
test -x "$JAVA_HOME/bin/javac" || { echo "A full JDK 21 with javac is required, not only a Java runtime." >&2; exit 1; }
mkdir -p "$tools/downloads" "$ANDROID_HOME/cmdline-tools"
if [ ! -x "$ANDROID_HOME/cmdline-tools/latest/bin/sdkmanager" ]; then
    package=$(python3 - <<'PY'
import re, urllib.request
xml = urllib.request.urlopen('https://dl.google.com/android/repository/repository2-1.xml').read().decode()
version = max(re.findall(r'commandlinetools-linux-(\d+)_latest.zip', xml), key=int)
print(f'commandlinetools-linux-{version}_latest.zip')
PY
)
    curl --fail --location --retry 3 "https://dl.google.com/android/repository/$package" -o "$tools/downloads/$package"
    unzip -q "$tools/downloads/$package" -d "$tools/downloads/command-line-tools"
    mv "$tools/downloads/command-line-tools/cmdline-tools" "$ANDROID_HOME/cmdline-tools/latest"
    rmdir "$tools/downloads/command-line-tools"
fi
sdkmanager="$ANDROID_HOME/cmdline-tools/latest/bin/sdkmanager"
printf 'y\n%.0s' {1..100} | "$sdkmanager" --sdk_root="$ANDROID_HOME" --licenses
"$sdkmanager" --sdk_root="$ANDROID_HOME" \
    "platform-tools" "platforms;android-35" "build-tools;35.0.0" \
    "emulator" "system-images;android-30;default;x86_64"
if [ ! -x "$GRADLE_HOME/bin/gradle" ]; then
    curl --fail --location --retry 3 https://services.gradle.org/distributions/gradle-8.13-bin.zip -o "$tools/downloads/gradle-8.13-bin.zip"
    printf '%s  %s\n' '20f1b1176237254a6fc204d8434196fa11a4cfb387567519c61556e8710aed78' "$tools/downloads/gradle-8.13-bin.zip" | sha256sum --check
    unzip -q "$tools/downloads/gradle-8.13-bin.zip" -d "$tools"
fi
if ! "$ANDROID_HOME/cmdline-tools/latest/bin/avdmanager" list avd | grep -q 'Name: ClientQ'; then
    printf 'no\n' | "$ANDROID_HOME/cmdline-tools/latest/bin/avdmanager" create avd \
        --name ClientQ --package "system-images;android-30;default;x86_64" --device pixel_2
fi
printf 'sdk.dir=%s\n' "$ANDROID_HOME" > "$project/local.properties"
printf 'export JAVA_HOME=%q\nexport ANDROID_HOME=%q\nexport ANDROID_SDK_ROOT=%q\nexport GRADLE_HOME=%q\nexport PATH=%q\n' \
    "$JAVA_HOME" "$ANDROID_HOME" "$ANDROID_SDK_ROOT" "$GRADLE_HOME" "$PATH" > "$project/.android-env"
echo "Android SDK, Gradle, and ClientQ emulator installed. Environment: $project/.android-env"
