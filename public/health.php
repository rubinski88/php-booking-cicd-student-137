<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/booking.php';

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store');

try {
    $root = dirname(__DIR__);
    $db = bookingConnect(require $root . '/db.php');
    $configFile = $root . '/db.php';
    bookingRoomLabel(dirname(realpath($configFile) ?: $configFile));
    bookingList($db);
    $revision = trim((string) file_get_contents($root . '/REVISION'));

    if (!preg_match('/\A[a-f0-9]{40}\z/', $revision)) {
        throw new RuntimeException('Invalid release revision.');
    }

    echo $revision, "\n";
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    echo "Unavailable\n";
}
