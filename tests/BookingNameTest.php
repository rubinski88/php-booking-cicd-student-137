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
}
