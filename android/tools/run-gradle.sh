#!/usr/bin/env bash
set -euo pipefail
project=$(cd "$(dirname "$0")/.." && pwd)
test -f "$project/.android-env" || { echo "Run android/tools/install-toolchain.sh first." >&2; exit 1; }
source "$project/.android-env"
exec "$project/gradlew" --project-dir "$project" "$@"
