<?php

require_once "services/RoomService.php";

class RoomController
{
    private $service;

    public function __construct()
    {
        $this->service = new RoomService();
    }

    public function getRooms()
    {
        echo json_encode($this->service->getRooms());
    }
}