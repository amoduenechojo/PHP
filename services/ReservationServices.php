<?php

require_once "repositories/ReservationRepository.php";
require_once "repositories/RoomRepository.php";
require_once "repositories/GuestRepository.php";
require_once "exceptions/ValidationException.php";


class ReservationServices {

    private $repository;
    private $roomRepository;
    private $guestRepository;

    public function __construct(
        ?ReservationRepository $repository = null,
        ?RoomRepository $roomRepository = null,
        ?GuestRepository $guestRepository = null
    ){
        $this->repository = $repository ?? new ReservationRepository();
        $this->roomRepository = $roomRepository ?? new RoomRepository();
        $this->guestRepository = $guestRepository ?? new GuestRepository();
    }


    public function getAllReservations(){
        return $this->repository->getAllReservations();
    }


    public function getReservationById($id){
        return $this->repository->getReservationById($id);
    }


    public function createReservation($data){
        $this->validateDates($data);
        $this->validateGuestAndRoom($data);
        $this->ensureRoomIsFree($data["room_id"], $data["check_in_date"], $data["check_out_date"]);

        $data["status"] = ReservationStatus::PENDING->value;

        return $this->repository->createReservation($data);
    }


    public function updateReservation($id, $data){
        $this->validateDates($data);
        $this->validateGuestAndRoom($data);
        $this->ensureRoomIsFree($data["room_id"], $data["check_in_date"], $data["check_out_date"], $id);

        $data["status"] = $data["status"] ?? ReservationStatus::PENDING->value;

        return $this->repository->updateReservation($id, $data);
    }


    public function confirmReservation($id){
        return $this->setStatus($id, ReservationStatus::CONFIRMED);
    }


    public function cancelReservation($id){
        return $this->setStatus($id, ReservationStatus::CANCELLED);
    }


    public function deleteReservation($id){
        return $this->repository->deleteReservation($id);
    }


    private function setStatus($id, ReservationStatus $status){
        $reservation = $this->repository->getReservationById($id);
        if (!$reservation) {
            throw new ValidationException("Reservation not found.");
        }

        return $this->repository->updateReservationStatus($id, $status->value);
    }


    private function validateGuestAndRoom($data){
        if (empty($data["guest_id"]) || !$this->guestRepository->getGuestById($data["guest_id"])) {
            throw new ValidationException("Guest does not exist.");
        }

        if (empty($data["room_id"])) {
            throw new ValidationException("Room is required.");
        }

        $room = $this->roomRepository->getRoomById($data["room_id"]);
        if (!$room) {
            throw new ValidationException("Room does not exist.");
        }

        if ($room["status"] !== RoomStatus::AVAILABLE->value) {
            throw new ValidationException("Room is not available for booking.");
        }
    }


    private function validateDates($data){
        if (empty($data["check_in_date"]) || empty($data["check_out_date"])) {
            throw new ValidationException("Check-in and check-out dates are required.");
        }

        $checkIn = date_create($data["check_in_date"]);
        $checkOut = date_create($data["check_out_date"]);

        if (!$checkIn || !$checkOut) {
            throw new ValidationException("Check-in and check-out dates must be valid dates.");
        }

        if ($checkIn < date_create('today')) {
            throw new ValidationException("Check-in date cannot be in the past.");
        }

        if ($checkOut <= $checkIn) {
            throw new ValidationException("Check-out date must be after the check-in date.");
        }
    }


    private function ensureRoomIsFree($roomId, $checkInDate, $checkOutDate, $excludeReservationId = null){
        if ($this->repository->hasOverlappingReservation($roomId, $checkInDate, $checkOutDate, $excludeReservationId)) {
            throw new ValidationException("Room is already booked for the selected dates.");
        }
    }

}
