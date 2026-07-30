<?php

use PHPUnit\Framework\TestCase;

class RoomTest extends TestCase
{
    public function testIsAvailableReturnsTrueWhenStatusIsAvailable()
    {
        $room = new Room(1, "101", RoomType::SINGLE, 100, RoomStatus::AVAILABLE);

        $this->assertTrue($room->isAvailable());
    }

    public function testIsAvailableReturnsFalseWhenStatusIsMaintenance()
    {
        $room = new Room(1, "101", RoomType::SINGLE, 100, RoomStatus::MAINTENANCE);

        $this->assertFalse($room->isAvailable());
    }

    public function testGettersReturnConstructorValues()
    {
        $room = new Room(5, "202", RoomType::DELUXE, 150.50, RoomStatus::AVAILABLE);

        $this->assertEquals(5, $room->getId());
        $this->assertEquals("202", $room->getRoomNumber());
        $this->assertEquals(RoomType::DELUXE, $room->getRoomType());
        $this->assertEquals(150.50, $room->getPrice());
        $this->assertEquals(RoomStatus::AVAILABLE, $room->getStatus());
    }

    public function testSettersUpdateState()
    {
        $room = new Room(1, "101", RoomType::SINGLE, 100, RoomStatus::AVAILABLE);

        $room->setRoomNumber("303");
        $room->setRoomType(RoomType::SUITE);
        $room->setPrice(300);
        $room->setStatus(RoomStatus::MAINTENANCE);

        $this->assertEquals("303", $room->getRoomNumber());
        $this->assertEquals(RoomType::SUITE, $room->getRoomType());
        $this->assertEquals(300, $room->getPrice());
        $this->assertEquals(RoomStatus::MAINTENANCE, $room->getStatus());
        $this->assertFalse($room->isAvailable());
    }
}
