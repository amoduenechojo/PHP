<?php

require_once "repositories/RoomRepository.php";
require_once "exceptions/ValidationException.php";

class RoomService{

    private $repository;

    public function __construct(?RoomRepository $repository = null){
        $this->repository = $repository ?? new RoomRepository();
    }



    public function getAllRooms(){
        return $this->repository->getAllRooms();
    }



    public function getRoomById($id){
        return $this->repository->getRoomById($id);
    }



    public function createRoom($data){
        $data["status"] = $data["status"] ?? RoomStatus::AVAILABLE->value;
        $this->validate($data);

        $existing = $this->repository->getRoomByNumber($data["room_number"]);
        if ($existing) {
            throw new ValidationException("A room with this number already exists.");
        }

        return $this->repository->createRoom($data);
    }



    public function updateRoom($id, $data){
        $this->validate($data);

        $existing = $this->repository->getRoomByNumber($data["room_number"]);
        if ($existing && (int) $existing["id"] !== (int) $id) {
            throw new ValidationException("A room with this number already exists.");
        }

        return $this->repository->updateRoom($id, $data);
    }



    public function deleteRoom($id){
        return $this->repository->deleteRoom($id);
    }



    public function getAvailableRooms(){
        return $this->repository->getAvailableRooms();
    }



    public function roomExists($id){
        return $this->repository->getRoomById($id) !== false;
    }

    private function validate($data){
        if (empty($data["room_number"])) {
            throw new ValidationException("Room number is required.");
        }

        if (empty($data["room_type"]) || RoomType::tryFrom($data["room_type"]) === null) {
            throw new ValidationException("A valid room type is required.");
        }

        if (!isset($data["price"]) || !is_numeric($data["price"]) || $data["price"] <= 0) {
            throw new ValidationException("Room price must be a positive number.");
        }

        if (empty($data["status"]) || RoomStatus::tryFrom($data["status"]) === null) {
            throw new ValidationException("A valid room status is required.");
        }
    }

}
