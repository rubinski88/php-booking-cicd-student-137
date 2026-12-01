<?php
declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function bookingName(mixed $value): string
{
    $name = is_string($value) ? trim($value) : '';
    if ($name === '' || strlen($name) > 120) {
        throw new InvalidArgumentException('Введите имя длиной от 1 до 120 байт.');
    }

    return $name;
}

function bookingConnect(array $config): PDO
{
    return new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function bookingComment(mixed $value): ?string
{
    if (!is_string($value)) {
        return null;
    }

    $comment = trim($value);
    if (strlen($comment) > 160) {
        throw new InvalidArgumentException('Сократите комментарий до 160 байт.');
    }

    return $comment === '' ? null : $comment;
}

function bookingAdd(PDO $db, string $name, ?string $comment = null): void
{
    $statement = $db->prepare(
        'INSERT INTO bookings (participant, comment) VALUES (:participant, :comment)'
    );
    $statement->execute(['participant' => $name, 'comment' => $comment]);
}

function bookingList(PDO $db): array
{
    $statement = $db->prepare('SELECT id, participant, comment FROM bookings ORDER BY id');
    $statement->execute();

    return $statement->fetchAll();
}

function bookingRoomLabel(string $directory): string
{
    $file = $directory . '/room-label.txt';
    if (!file_exists($file)) {
        return 'Зал не назначен';
    }
    if (!is_readable($file)) {
        throw new RuntimeException('Room label file is missing or unreadable.');
    }

    $content = file_get_contents($file);
    if ($content === false || trim($content) === '') {
        throw new RuntimeException('Room label file is empty or unreadable.');
    }

    return trim($content);
}
