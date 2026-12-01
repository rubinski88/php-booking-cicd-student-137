#!/usr/bin/env bash
set -euo pipefail

if [[ ! $RUN_ID =~ ^[0-9]+$ ]]; then
    echo 'Expected a numeric run ID' >&2
    exit 64
fi

run_url="repos/$GITHUB_REPOSITORY/actions/runs/$RUN_ID"
selection=$(gh api "$run_url" | php ops/check-staged-release.php run)
read -r attempt revision <<< "$selection"

gh api --paginate --slurp "$run_url/attempts/$attempt/jobs" |
    php ops/check-staged-release.php jobs

gh run download "$RUN_ID" --name "booking-release-$attempt" --dir incoming
printf 'REVISION=%s\n' "$revision" >> "$GITHUB_ENV"
printf 'Selected run %s, attempt %s, revision %s\n' "$RUN_ID" "$attempt" "$revision"
