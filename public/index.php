<?php
declare(strict_types=1);

require dirname(__DIR__) . '/src/booking.php';

session_name($_SERVER['BOOKING_SESSION'] ?? 'BookingLocal');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$error = null;

try {
    $configFile = dirname(__DIR__) . '/db.php';
    $db = bookingConnect(require $configFile);
    $room = bookingRoomLabel(dirname(realpath($configFile) ?: $configFile));

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? null;
        if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
            http_response_code(403);
            exit('Проверка формы не прошла. Откройте страницу заново.');
        }

        try {
            bookingAdd(
                $db,
                bookingName($_POST['participant'] ?? null),
                bookingComment($_POST['comment'] ?? null),
            );
            header('Location: /', true, 303);
            exit;
        } catch (InvalidArgumentException $exception) {
            http_response_code(422);
            $error = $exception->getMessage();
        }
    }

    $bookings = bookingList($db);
} catch (Throwable $exception) {
    error_log($exception->getMessage());
    http_response_code(503);
    exit('Бронирование временно недоступно.');
}
?>
<!doctype html>
<html lang="ru">
<meta charset="utf-8">
<title>Бронирование занятий</title>
<h1>Бронирование занятий</h1>
<p><?= e($room) ?></p>
<?php if ($error !== null): ?>
<p><?= e($error) ?></p>
<?php endif; ?>
<form method="post">
    <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
    <label>Имя <input name="participant" required></label>
    <label>Комментарий <input name="comment"></label>
    <button>Подтвердить запись</button>
</form>
<ul>
<?php foreach ($bookings as $booking): ?>
<li>
    <?= e($booking['id']) ?>. <?= e($booking['participant']) ?>
    <?php if ($booking['comment'] !== null): ?>
        <span><?= e($booking['comment']) ?></span>
    <?php endif; ?>
</li>
<?php endforeach; ?>
</ul>
</html>
