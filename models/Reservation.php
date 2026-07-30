<?php

class Reservation {

    public $id;
    public $guestId;
    public $roomId;
    public $checkInDate;
    public $checkOutDate;
    public ReservationStatus $status;

    public function __construct($id, $guestId, $roomId, $checkInDate, $checkOutDate, ReservationStatus $status = ReservationStatus::PENDING) {
        $this->id = $id;
        $this->guestId = $guestId;
        $this->roomId = $roomId;
        $this->checkInDate = $checkInDate;
        $this->checkOutDate = $checkOutDate;
        $this->status = $status;
    }

    public function getId() {
        return $this->id;
    }


    public function getGuestId() {
        return $this->guestId;
    }


    public function setGuestId($guestId) {
        $this->guestId = $guestId;
    }


    public function getRoomId() {
        return $this->roomId;
    }

    public function setRoomId($roomId) {
        $this->roomId = $roomId;
    }

    public function getCheckInDate() {
        return $this->checkInDate;
    }


    public function setCheckInDate($checkInDate) {
        $this->checkInDate = $checkInDate;
    }

    public function getCheckOutDate() {
        return $this->checkOutDate;
    }


    public function setCheckOutDate($checkOutDate) {
        $this->checkOutDate = $checkOutDate;
    }

    public function getStatus() {
        return $this->status;
    }


    public function setStatus(ReservationStatus $status) {
        $this->status = $status;
    }

}
