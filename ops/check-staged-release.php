<?php

declare(strict_types=1);

function rejectRelease(string $message): never
{
    fwrite(STDERR, $message . PHP_EOL);
    exit(1);
}

try {
    $response = json_decode(stream_get_contents(STDIN), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException) {
    rejectRelease('GitHub API response is not valid JSON');
}

if (($argv[1] ?? '') === 'run') {
    if (($response['path'] ?? null) !== '.github/workflows/ci.yml'
        || ($response['event'] ?? null) !== 'push'
        || ($response['head_branch'] ?? null) !== 'main'
        || ($response['head_repository']['full_name'] ?? null) !== getenv('GITHUB_REPOSITORY')
        || ($response['conclusion'] ?? null) !== 'success'
    ) {
        rejectRelease('Expected a successful CI push to main in this repository');
    }

    $attempt = $response['run_attempt'] ?? null;
    $revision = $response['head_sha'] ?? null;
    if (!is_int($attempt) || $attempt < 1) {
        rejectRelease('Expected a positive integer attempt number');
    }
    if (!is_string($revision) || preg_match('/\\A[a-f0-9]{40}\\z/', $revision) !== 1) {
        rejectRelease('Expected a full 40-character commit SHA');
    }

    printf("%d %s\n", $attempt, $revision);
    exit(0);
}

if (($argv[1] ?? '') !== 'jobs' || !is_array($response)) {
    rejectRelease('Expected pages of jobs for the staging attempt');
}

foreach ($response as $page) {
    foreach (($page['jobs'] ?? []) as $job) {
        if (($job['name'] ?? null) === 'Deploy and verify staging'
            && ($job['conclusion'] ?? null) === 'success'
        ) {
            exit(0);
        }
    }
}

rejectRelease('No successful staging job in the selected attempt');
