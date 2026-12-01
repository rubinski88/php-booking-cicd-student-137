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

    return strtoupper($name);
}

function bookingConnect(array $config): PDO
{
    return new PDO($config['dsn'], $config['user'], $config['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
}

function bookingAdd(PDO $db, string $name): void
{
    $statement = $db->prepare('INSERT INTO bookings (participant) VALUES (:participant)');
    $statement->execute(['participant' => $name]);
}

function bookingList(PDO $db): array
{
    $statement = $db->prepare('SELECT id, participant FROM bookings ORDER BY id');
    $statement->execute();

    return $statement->fetchAll();
}
