<?php

use PHPUnit\Framework\TestCase;

class GuestRepositoryTest extends TestCase
{
    private $pdo;
    private $statement;
    private $repository;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->statement = $this->createMock(PDOStatement::class);
        $this->repository = new GuestRepository($this->pdo);
    }

    public function testGetAllGuestsRunsASelectAndReturnsEveryRow()
    {
        $rows = [['id' => 1, 'name' => 'Amodu'], ['id' => 2, 'name' => 'Nnah']];

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('SELECT * FROM guests'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())->method('execute')->willReturn(true);
        $this->statement->method('fetchAll')->willReturn($rows);

        $this->assertEquals($rows, $this->repository->getAllGuests());
    }

    public function testGetGuestByIdFiltersByIdAndReturnsOneRow()
    {
        $row = ['id' => 1, 'name' => 'Amodu'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('WHERE id = :id'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())->method('bindParam')->with(':id', 1);
        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetch')->willReturn($row);

        $this->assertEquals($row, $this->repository->getGuestById(1));
    }

    public function testGetGuestByEmailFiltersByEmail()
    {
        $this->pdo->method('prepare')
            ->with($this->stringContains('WHERE email = :email'))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetch')->willReturn(false);

        $this->assertFalse($this->repository->getGuestByEmail('missing@example.com'));
    }

    public function testCreateGuestInsertsTheProvidedFields()
    {
        $data = ['name' => 'Amodu', 'email' => 'amodu@example.com', 'phone' => '08012345678'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('INSERT INTO guests'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(3))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->createGuest($data));
    }

    public function testUpdateGuestUpdatesTheProvidedFields()
    {
        $data = ['name' => 'Amodu', 'email' => 'amodu@example.com', 'phone' => '08012345678'];

        $this->pdo->method('prepare')
            ->with($this->stringContains('UPDATE guests'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(4))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->updateGuest(1, $data));
    }

    public function testDeleteGuestRemovesTheRowById()
    {
        $this->pdo->method('prepare')
            ->with($this->stringContains('DELETE FROM guests'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())->method('bindParam')->with(':id', 1);
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->deleteGuest(1));
    }
}
