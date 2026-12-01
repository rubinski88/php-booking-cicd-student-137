<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/src/booking.php';

final class BookingNameTest extends TestCase
{
    public function testRemovesOuterSpaces(): void
    {
        self::assertSame('Anna', bookingName(' Anna '));
    }

    public function testRejectsBlankInput(): void
    {
        $this->expectException(InvalidArgumentException::class);
        bookingName('   ');
    }
    public function testUsesDefaultRoomLabelWhenFileIsAbsent(): void
    {
        $directory = sys_get_temp_dir() . '/booking-label-' . bin2hex(random_bytes(6));
        mkdir($directory);

        try {
            self::assertSame('Зал не назначен', bookingRoomLabel($directory));
        } finally {
            rmdir($directory);
        }
    }
}
