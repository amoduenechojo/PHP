<?php

require_once "repositories/RoomRepository.php";

class RoomService
{
    private $repository;

    public function __construct()
    {
        $this->repository = new RoomRepository();
    }

    public function getRooms()
    {
        return $this->repository->getAllRooms();
    }

    public function getRoomById($id)
    {
        return $this->repository->getRoomById($id);
    }

    public function createRoom($data)
    {
        return $this->repository->createRoom($data);
    }

    public function updateRoom($id, $data)
    {
        return $this->repository->updateRoom($id, $data);
    }

    public function deleteRoom($id)
    {
        return $this->repository->deleteRoom($id);
    }
    public function getAvailableRooms()
    {
        return $this->repository->getAvailableRooms();
    }

    public function roomExists($id)
    {
        return $this->repository->getRoomById($id) != null;
    }
}