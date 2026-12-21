<?php

declare(strict_types=1);

namespace App\Tests\Entity;

use App\Entity\Reservation;
use PHPUnit\Framework\TestCase;

final class ReservationTest extends TestCase
{
    public function testDateFormattingWithoutAReservationDate(): void
    {
        $reservation = new Reservation();

        self::assertNull($reservation->getHeure());
        self::assertNull($reservation->getHeureFormat());
        self::assertNull($reservation->getDateOnlyFormat());
        self::assertNull($reservation->getDateTimeFormat());
    }

    public function testDateAndTimeCanBeCombined(): void
    {
        $date = new \DateTime('2030-06-15 00:00:00');
        $time = new \DateTime('2030-06-01 19:30:00');

        $reservation = (new Reservation())->setDateAndTime($date, $time);

        self::assertSame('2030-06-15', $reservation->getDateOnlyFormat());
        self::assertSame('19:30', $reservation->getHeureFormat());
        self::assertSame('15/06/2030 19:30', $reservation->getDateTimeFormat());
        self::assertSame('00:00:00', $date->format('H:i:s'));
    }

    public function testUpdatingTimePreservesTheReservationDate(): void
    {
        $reservation = (new Reservation())
            ->setDate(new \DateTime('2030-06-15 12:00:00'))
            ->setHeure(new \DateTime('2030-06-01 20:15:00'));

        self::assertSame('15/06/2030 20:15', $reservation->getDateTimeFormat());
    }
}
