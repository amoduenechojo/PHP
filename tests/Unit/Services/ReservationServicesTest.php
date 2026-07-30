<?php

use PHPUnit\Framework\TestCase;

class ReservationServicesTest extends TestCase
{
    private $reservationRepository;
    private $roomRepository;
    private $guestRepository;
    private $service;

    private $existingGuest = ['id' => 1, 'name' => 'Amodu'];
    private $availableRoom = ['id' => 1, 'status' => 'available'];
    private $maintenanceRoom = ['id' => 1, 'status' => 'maintenance'];

    protected function setUp(): void
    {
        $this->reservationRepository = $this->createMock(ReservationRepository::class);
        $this->roomRepository = $this->createMock(RoomRepository::class);
        $this->guestRepository = $this->createMock(GuestRepository::class);

        $this->service = new ReservationServices(
            $this->reservationRepository,
            $this->roomRepository,
            $this->guestRepository
        );
    }

    private function validReservationData(array $overrides = [])
    {
        return array_merge([
            'guest_id' => 1,
            'room_id' => 1,
            'check_in_date' => '2099-01-10',
            'check_out_date' => '2099-01-15',
        ], $overrides);
    }

    public function testCreateReservationPersistsAsPendingWhenTheRoomIsFree()
    {
        $this->guestRepository->method('getGuestById')->willReturn($this->existingGuest);
        $this->roomRepository->method('getRoomById')->willReturn($this->availableRoom);
        $this->reservationRepository->method('hasOverlappingReservation')->willReturn(false);

        $this->reservationRepository->expects($this->once())
            ->method('createReservation')
            ->with($this->callback(function ($data) {
                return $data['status'] === ReservationStatus::PENDING->value;
            }))
            ->willReturn(true);

        $result = $this->service->createReservation($this->validReservationData());

        $this->assertTrue($result);
    }

    public function testCreateReservationRejectsMissingDates()
    {
        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData(['check_in_date' => '']));
    }

    public function testCreateReservationRejectsAnUnparsableDate()
    {
        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData(['check_in_date' => 'not-a-date']));
    }

    public function testCreateReservationRejectsACheckInDateInThePast()
    {
        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData([
            'check_in_date' => '2000-01-01',
            'check_out_date' => '2000-01-05',
        ]));
    }

    public function testCreateReservationRejectsACheckOutDateThatIsNotAfterCheckIn()
    {
        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData([
            'check_in_date' => '2099-01-10',
            'check_out_date' => '2099-01-10',
        ]));
    }

    public function testCreateReservationRejectsANonExistentGuest()
    {
        $this->guestRepository->method('getGuestById')->willReturn(false);
        $this->reservationRepository->expects($this->never())->method('createReservation');

        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData());
    }

    public function testCreateReservationRejectsANonExistentRoom()
    {
        $this->guestRepository->method('getGuestById')->willReturn($this->existingGuest);
        $this->roomRepository->method('getRoomById')->willReturn(false);
        $this->reservationRepository->expects($this->never())->method('createReservation');

        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData());
    }

    public function testCreateReservationRejectsARoomUnderMaintenance()
    {
        $this->guestRepository->method('getGuestById')->willReturn($this->existingGuest);
        $this->roomRepository->method('getRoomById')->willReturn($this->maintenanceRoom);
        $this->reservationRepository->expects($this->never())->method('createReservation');

        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData());
    }

    public function testCreateReservationRejectsOverlappingDatesForTheSameRoom()
    {
        $this->guestRepository->method('getGuestById')->willReturn($this->existingGuest);
        $this->roomRepository->method('getRoomById')->willReturn($this->availableRoom);
        $this->reservationRepository->method('hasOverlappingReservation')->willReturn(true);
        $this->reservationRepository->expects($this->never())->method('createReservation');

        $this->expectException(ValidationException::class);

        $this->service->createReservation($this->validReservationData());
    }

    public function testConfirmReservationUpdatesAnExistingReservationsStatus()
    {
        $this->reservationRepository->method('getReservationById')->willReturn(['id' => 1]);
        $this->reservationRepository->expects($this->once())
            ->method('updateReservationStatus')
            ->with(1, ReservationStatus::CONFIRMED->value)
            ->willReturn(true);

        $this->assertTrue($this->service->confirmReservation(1));
    }

    public function testConfirmReservationRejectsAnUnknownReservation()
    {
        $this->reservationRepository->method('getReservationById')->willReturn(false);
        $this->reservationRepository->expects($this->never())->method('updateReservationStatus');

        $this->expectException(ValidationException::class);

        $this->service->confirmReservation(999);
    }

    public function testCancelReservationUpdatesAnExistingReservationsStatus()
    {
        $this->reservationRepository->method('getReservationById')->willReturn(['id' => 1]);
        $this->reservationRepository->expects($this->once())
            ->method('updateReservationStatus')
            ->with(1, ReservationStatus::CANCELLED->value)
            ->willReturn(true);

        $this->assertTrue($this->service->cancelReservation(1));
    }

    public function testCancelReservationRejectsAnUnknownReservation()
    {
        $this->reservationRepository->method('getReservationById')->willReturn(false);
        $this->reservationRepository->expects($this->never())->method('updateReservationStatus');

        $this->expectException(ValidationException::class);

        $this->service->cancelReservation(999);
    }

    public function testDeleteReservationDelegatesToTheRepository()
    {
        $this->reservationRepository->expects($this->once())
            ->method('deleteReservation')
            ->with(1)
            ->willReturn(true);

        $this->assertTrue($this->service->deleteReservation(1));
    }

    public function testGetAllReservationsDelegatesToTheRepository()
    {
        $this->reservationRepository->method('getAllReservations')->willReturn([['id' => 1], ['id' => 2]]);

        $this->assertCount(2, $this->service->getAllReservations());
    }
}
