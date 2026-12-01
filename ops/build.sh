#!/usr/bin/env bash
set -euo pipefail

revision=$(git rev-parse HEAD)
work=$(mktemp -d)
trap 'rm -rf -- "$work"' EXIT
destination="$PWD/dist"

mkdir -p "$destination"
git archive "$revision" composer.json composer.lock public src sql/schema.sql sql/migrations |
    tar -xf - -C "$work"

composer --working-dir="$work" install --no-dev --no-interaction
printf '%s\n' "$revision" > "$work/REVISION"
tar -czf "$destination/release.tar.gz" -C "$work" .

cd "$destination"
sha256sum release.tar.gz > release.sha256
