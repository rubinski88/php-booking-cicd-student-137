<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/src/booking.php';

final class BookingDatabaseTest extends TestCase
{
    public function testSavesAndReadsBooking(): void
    {
        $db = bookingConnect([
            'dsn' => 'mysql:host=localhost;dbname=booking_ci_test;charset=utf8mb4',
            'user' => 'booking_ci_test',
            'password' => (string) getenv('BOOKING_CI_PASSWORD'),
        ]);
        $db->beginTransaction();

        try {
            bookingAdd($db, "O'Neil", 'Нужен коврик');
            $rows = bookingList($db);
            $comments = array_column($rows, 'comment', 'participant');
            self::assertSame('Нужен коврик', $comments["O'Neil"] ?? null);
        } finally {
            $db->rollBack();
        }
    }
}
