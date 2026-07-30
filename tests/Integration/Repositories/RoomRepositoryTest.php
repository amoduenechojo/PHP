<?php

use PHPUnit\Framework\TestCase;

class RoomRepositoryTest extends TestCase
{
    private $pdo;
    private $statement;
    private $repository;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->statement = $this->createMock(PDOStatement::class);
        $this->repository = new RoomRepository($this->pdo);
    }

    public function testGetAllRoomsRunsASelectAndReturnsEveryRow()
    {
        $rows = [['id' => 1], ['id' => 2]];

        $this->pdo->method('prepare')
            ->with($this->stringContains('SELECT * FROM rooms'))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchAll')->willReturn($rows);

        $this->assertEquals($rows, $this->repository->getAllRooms());
    }

    public function testGetRoomByNumberFiltersByRoomNumber()
    {
        $row = ['id' => 1, 'room_number' => '101'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('WHERE room_number = :room_number'))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetch')->willReturn($row);

        $this->assertEquals($row, $this->repository->getRoomByNumber('101'));
    }

    public function testGetAvailableRoomsFiltersByAvailableStatus()
    {
        $rows = [['id' => 1, 'status' => 'available']];

        $this->pdo->method('prepare')
            ->with($this->stringContains('WHERE status = :status'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())
            ->method('bindValue')
            ->with(':status', RoomStatus::AVAILABLE->value);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchAll')->willReturn($rows);

        $this->assertEquals($rows, $this->repository->getAvailableRooms());
    }

    public function testCreateRoomInsertsTheProvidedFields()
    {
        $data = ['room_number' => '101', 'room_type' => 'single', 'price' => 100, 'status' => 'available'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('INSERT INTO rooms'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(4))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->createRoom($data));
    }

    public function testUpdateRoomUpdatesTheProvidedFields()
    {
        $data = ['room_number' => '101', 'room_type' => 'single', 'price' => 100, 'status' => 'available'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('UPDATE rooms'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(5))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->updateRoom(1, $data));
    }

    public function testDeleteRoomRemovesTheRowById()
    {
        $this->pdo->method('prepare')
            ->with($this->stringContains('DELETE FROM rooms'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())->method('bindParam')->with(':id', 1);
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->deleteRoom(1));
    }
}
