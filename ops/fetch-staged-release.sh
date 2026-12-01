#!/usr/bin/env bash
set -euo pipefail

if [[ ! $RUN_ID =~ ^[0-9]+$ ]]; then
    echo 'Expected a numeric run ID' >&2
    exit 64
fi

run=$(gh api "repos/$GITHUB_REPOSITORY/actions/runs/$RUN_ID")
jq -e --arg repo "$GITHUB_REPOSITORY" '
    .path == ".github/workflows/ci.yml" and
    .event == "push" and
    .head_branch == "main" and
    .head_repository.full_name == $repo and
    .conclusion == "success"
' <<< "$run" > /dev/null

attempt=$(jq -er '.run_attempt | numbers' <<< "$run")
revision=$(jq -er '.head_sha | select(test("^[a-f0-9]{40}$"))' <<< "$run")

gh api "repos/$GITHUB_REPOSITORY/actions/runs/$RUN_ID/attempts/$attempt/jobs" |
    jq -e 'any(.jobs[]; .name == "Deploy and verify staging" and .conclusion == "success")'         > /dev/null

gh run download "$RUN_ID" --name "booking-release-$attempt" --dir incoming
printf 'REVISION=%s\n' "$revision" >> "$GITHUB_ENV"
printf 'Selected run %s, attempt %s, revision %s\n' "$RUN_ID" "$attempt" "$revision"
