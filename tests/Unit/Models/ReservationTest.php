<?php

use PHPUnit\Framework\TestCase;

class ReservationTest extends TestCase
{
    public function testDefaultsToPendingStatusWhenNotProvided()
    {
        $reservation = new Reservation(1, 2, 3, "2026-08-01", "2026-08-05");

        $this->assertEquals(ReservationStatus::PENDING, $reservation->getStatus());
    }

    public function testAcceptsAnExplicitStatus()
    {
        $reservation = new Reservation(1, 2, 3, "2026-08-01", "2026-08-05", ReservationStatus::CONFIRMED);

        $this->assertEquals(ReservationStatus::CONFIRMED, $reservation->getStatus());
    }

    public function testGettersReturnConstructorValues()
    {
        $reservation = new Reservation(1, 2, 3, "2026-08-01", "2026-08-05");

        $this->assertEquals(1, $reservation->getId());
        $this->assertEquals(2, $reservation->getGuestId());
        $this->assertEquals(3, $reservation->getRoomId());
        $this->assertEquals("2026-08-01", $reservation->getCheckInDate());
        $this->assertEquals("2026-08-05", $reservation->getCheckOutDate());
    }

    public function testSettersUpdateState()
    {
        $reservation = new Reservation(1, 2, 3, "2026-08-01", "2026-08-05");

        $reservation->setGuestId(9);
        $reservation->setRoomId(8);
        $reservation->setCheckInDate("2026-09-01");
        $reservation->setCheckOutDate("2026-09-05");
        $reservation->setStatus(ReservationStatus::CANCELLED);

        $this->assertEquals(9, $reservation->getGuestId());
        $this->assertEquals(8, $reservation->getRoomId());
        $this->assertEquals("2026-09-01", $reservation->getCheckInDate());
        $this->assertEquals("2026-09-05", $reservation->getCheckOutDate());
        $this->assertEquals(ReservationStatus::CANCELLED, $reservation->getStatus());
    }
}
