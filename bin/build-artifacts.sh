#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
mkdir -p artifacts
composer validate --no-check-publish
composer archive --format=zip --dir="$(pwd)/artifacts" --no-interaction --no-plugins --no-scripts
