<?php

use PHPUnit\Framework\TestCase;

class GuestServiceTest extends TestCase
{
    private $repository;
    private $service;

    protected function setUp(): void
    {
        $this->repository = $this->createMock(GuestRepository::class);
        $this->service = new GuestService($this->repository);
    }

    public function testGetAllGuestsReturnsAllGuestsFromTheRepository()
    {
        $this->repository->expects($this->once())
            ->method('getAllGuests')
            ->willReturn([
                ['id' => 1, 'name' => 'Amodu Enechojo'],
                ['id' => 2, 'name' => 'Nnah Tochukwu'],
            ]);

        $result = $this->service->getAllGuests();

        $this->assertCount(2, $result);
    }

    public function testGetGuestByIdReturnsTheMatchingGuest()
    {
        $this->repository->method('getGuestById')
            ->with(1)
            ->willReturn(['id' => 1, 'name' => 'Amodu Enechojo']);

        $result = $this->service->getGuestById(1);

        $this->assertEquals('Amodu Enechojo', $result['name']);
    }

    public function testCreateGuestPersistsValidData()
    {
        $data = ['name' => 'Amodu', 'email' => 'amodu@example.com', 'phone' => '08012345678'];

        $this->repository->method('getGuestByEmail')->willReturn(false);
        $this->repository->expects($this->once())
            ->method('createGuest')
            ->with($data)
            ->willReturn(true);

        $result = $this->service->createGuest($data);

        $this->assertTrue($result);
    }

    public function testCreateGuestRejectsAMissingName()
    {
        $this->repository->expects($this->never())->method('createGuest');

        $this->expectException(ValidationException::class);

        $this->service->createGuest(['email' => 'amodu@example.com', 'phone' => '08012345678']);
    }

    public function testCreateGuestRejectsAnInvalidEmail()
    {
        $this->expectException(ValidationException::class);

        $this->service->createGuest(['name' => 'Amodu', 'email' => 'not-an-email', 'phone' => '08012345678']);
    }

    public function testCreateGuestRejectsAMissingPhoneNumber()
    {
        $this->expectException(ValidationException::class);

        $this->service->createGuest(['name' => 'Amodu', 'email' => 'amodu@example.com']);
    }

    public function testCreateGuestRejectsADuplicateEmail()
    {
        $this->repository->method('getGuestByEmail')
            ->willReturn(['id' => 5, 'email' => 'amodu@example.com']);

        $this->repository->expects($this->never())->method('createGuest');

        $this->expectException(ValidationException::class);

        $this->service->createGuest(['name' => 'Amodu', 'email' => 'amodu@example.com', 'phone' => '08012345678']);
    }

    public function testUpdateGuestAllowsKeepingTheirOwnEmail()
    {
        $data = ['name' => 'Amodu', 'email' => 'amodu@example.com', 'phone' => '08012345678'];

        $this->repository->method('getGuestByEmail')
            ->willReturn(['id' => 1, 'email' => 'amodu@example.com']);

        $this->repository->expects($this->once())
            ->method('updateGuest')
            ->with(1, $data)
            ->willReturn(true);

        $result = $this->service->updateGuest(1, $data);

        $this->assertTrue($result);
    }

    public function testUpdateGuestRejectsAnotherGuestsEmail()
    {
        $data = ['name' => 'Amodu', 'email' => 'taken@example.com', 'phone' => '08012345678'];

        $this->repository->method('getGuestByEmail')
            ->willReturn(['id' => 2, 'email' => 'taken@example.com']);

        $this->repository->expects($this->never())->method('updateGuest');

        $this->expectException(ValidationException::class);

        $this->service->updateGuest(1, $data);
    }

    public function testDeleteGuestDelegatesToTheRepository()
    {
        $this->repository->expects($this->once())
            ->method('deleteGuest')
            ->with(1)
            ->willReturn(true);

        $result = $this->service->deleteGuest(1);

        $this->assertTrue($result);
    }
}
