<?php

use PHPUnit\Framework\TestCase;

class RoomServiceTest extends TestCase
{
    private $repository;
    private $service;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(RoomRepository::class);
        $this->service = new RoomService($this->repository);
    }

    public function testGetAllRoomsReturnsAllRoomsFromTheRepository()
    {
        $this->repository->method('getAllRooms')->willReturn([['id' => 1], ['id' => 2]]);

        $this->assertCount(2, $this->service->getAllRooms());
    }

    public function testGetAvailableRoomsDelegatesToTheRepository()
    {
        $this->repository->expects($this->once())
            ->method('getAvailableRooms')
            ->willReturn([['id' => 1, 'status' => 'available']]);

        $result = $this->service->getAvailableRooms();

        $this->assertCount(1, $result);
    }

    public function testCreateRoomPersistsValidDataAndDefaultsToAvailable()
    {
        $data = ['room_number' => '101', 'room_type' => 'single', 'price' => 100];

        $this->repository->method('getRoomByNumber')->willReturn(false);
        $this->repository->expects($this->once())
            ->method('createRoom')
            ->with($this->callback(function ($submitted) {
                return $submitted['status'] === RoomStatus::AVAILABLE->value;
            }))
            ->willReturn(true);

        $result = $this->service->createRoom($data);

        $this->assertTrue($result);
    }

    public function testCreateRoomRejectsAMissingRoomNumber()
    {
        $this->expectException(ValidationException::class);

        $this->service->createRoom(['room_type' => 'single', 'price' => 100]);
    }

    public function testCreateRoomRejectsAnInvalidRoomType()
    {
        $this->expectException(ValidationException::class);

        $this->service->createRoom(['room_number' => '101', 'room_type' => 'castle', 'price' => 100]);
    }

    /**
     * @dataProvider invalidPriceProvider
     */
    public function testCreateRoomRejectsAnInvalidPrice($price)
    {
        $this->expectException(ValidationException::class);

        $this->service->createRoom(['room_number' => '101', 'room_type' => 'single', 'price' => $price]);
    }

    public static function invalidPriceProvider()
    {
        return [
            'zero' => [0],
            'negative' => [-50],
            'non-numeric' => ['free'],
        ];
    }

    public function testCreateRoomRejectsADuplicateRoomNumber()
    {
        $this->repository->method('getRoomByNumber')->willReturn(['id' => 9, 'room_number' => '101']);
        $this->repository->expects($this->never())->method('createRoom');

        $this->expectException(ValidationException::class);

        $this->service->createRoom(['room_number' => '101', 'room_type' => 'single', 'price' => 100]);
    }

    public function testUpdateRoomAllowsKeepingItsOwnRoomNumber()
    {
        $data = ['room_number' => '101', 'room_type' => 'single', 'price' => 100, 'status' => 'available'];

        $this->repository->method('getRoomByNumber')->willReturn(['id' => 1, 'room_number' => '101']);
        $this->repository->expects($this->once())->method('updateRoom')->with(1, $data)->willReturn(true);

        $this->assertTrue($this->service->updateRoom(1, $data));
    }

    public function testUpdateRoomRejectsARoomNumberAlreadyUsedByAnotherRoom()
    {
        $data = ['room_number' => '101', 'room_type' => 'single', 'price' => 100, 'status' => 'available'];

        $this->repository->method('getRoomByNumber')->willReturn(['id' => 2, 'room_number' => '101']);
        $this->repository->expects($this->never())->method('updateRoom');

        $this->expectException(ValidationException::class);

        $this->service->updateRoom(1, $data);
    }

    public function testRoomExistsReturnsTrueWhenTheRepositoryFindsARow()
    {
        $this->repository->method('getRoomById')->willReturn(['id' => 1]);

        $this->assertTrue($this->service->roomExists(1));
    }

    public function testRoomExistsReturnsFalseWhenTheRepositoryFindsNoRow()
    {
        $this->repository->method('getRoomById')->willReturn(false);

        $this->assertFalse($this->service->roomExists(1));
    }
}
