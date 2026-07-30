<?php

use PHPUnit\Framework\TestCase;

class ReservationRepositoryTest extends TestCase
{
    private $pdo;
    private $statement;
    private $repository;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
        $this->statement = $this->createMock(PDOStatement::class);
        $this->repository = new ReservationRepository($this->pdo);
    }

    public function testGetAllReservationsRunsASelectAndReturnsEveryRow()
    {
        $rows = [['id' => 1], ['id' => 2]];

        $this->pdo->method('prepare')
            ->with($this->stringContains('SELECT * FROM reservations'))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchAll')->willReturn($rows);

        $this->assertEquals($rows, $this->repository->getAllReservations());
    }

    public function testHasOverlappingReservationReturnsTrueWhenCountIsPositive()
    {
        $this->pdo->method('prepare')
            ->with($this->logicalAnd(
                $this->stringContains('room_id = :room_id'),
                $this->stringContains('check_in_date < :check_out_date'),
                $this->stringContains('check_out_date > :check_in_date')
            ))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchColumn')->willReturn(2);

        $this->assertTrue($this->repository->hasOverlappingReservation(1, '2099-01-10', '2099-01-15'));
    }

    public function testHasOverlappingReservationReturnsFalseWhenCountIsZero()
    {
        $this->pdo->method('prepare')->willReturn($this->statement);
        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchColumn')->willReturn(0);

        $this->assertFalse($this->repository->hasOverlappingReservation(1, '2099-01-10', '2099-01-15'));
    }

    public function testHasOverlappingReservationExcludesTheGivenReservationIdWhenUpdating()
    {
        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with($this->stringContains('AND id != :exclude_id'))
            ->willReturn($this->statement);

        $this->statement->method('execute')->willReturn(true);
        $this->statement->method('fetchColumn')->willReturn(0);

        $this->repository->hasOverlappingReservation(1, '2099-01-10', '2099-01-15', 5);
    }

    public function testCreateReservationInsertsTheProvidedFieldsIncludingStatus()
    {
        $data = [
            'guest_id' => 1,
            'room_id' => 1,
            'check_in_date' => '2099-01-10',
            'check_out_date' => '2099-01-15',
            'status' => ReservationStatus::PENDING->value,
        ];

        $this->pdo->method('prepare')
            ->with($this->stringContains('INSERT INTO reservations'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(5))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->createReservation($data));
    }

    public function testUpdateReservationStatusUpdatesOnlyTheStatusColumn()
    {
        $this->pdo->method('prepare')
            ->with($this->stringContains('SET status = :status'))
            ->willReturn($this->statement);

        $this->statement->expects($this->exactly(2))->method('bindParam');
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->updateReservationStatus(1, ReservationStatus::CONFIRMED->value));
    }

    public function testDeleteReservationRemovesTheRowById()
    {
        $this->pdo->method('prepare')
            ->with($this->stringContains('DELETE FROM reservations'))
            ->willReturn($this->statement);

        $this->statement->expects($this->once())->method('bindParam')->with(':id', 1);
        $this->statement->expects($this->once())->method('execute')->willReturn(true);

        $this->assertTrue($this->repository->deleteReservation(1));
    }
}
