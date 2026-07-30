<?php

require_once "services/RoomService.php";
require_once "controllers/BaseController.php";

class RoomController extends BaseController {

    private $service;

    public function __construct(?RoomService $service = null){
        $this->service = $service ?? new RoomService();
    }

    public function getAllRooms(){
        $this->handle(function () {
            $rooms = $this->service->getAllRooms();
            $this->jsonResponse(200, ['success' => true, 'data' => $rooms]);
        });
    }

    public function getAvailableRooms(){
        $this->handle(function () {
            $rooms = $this->service->getAvailableRooms();
            $this->jsonResponse(200, ['success' => true, 'data' => $rooms]);
        });
    }

    public function getRoomById($id){
        $this->handle(function () use ($id) {
            $room = $this->service->getRoomById($id);

            if (!$room) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Room not found.']);
                return;
            }

            $this->jsonResponse(200, ['success' => true, 'data' => $room]);
        });
    }

    public function createRoom(){
        $this->handle(function () {
            $data = $this->getRequestBody();
            $this->service->createRoom($data);
            $this->jsonResponse(201, ['success' => true, 'message' => 'Room created successfully.']);
        });
    }

    public function updateRoom($id){
        $this->handle(function () use ($id) {
            if (!$this->service->roomExists($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Room not found.']);
                return;
            }

            $data = $this->getRequestBody();
            $this->service->updateRoom($id, $data);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Room updated successfully.']);
        });
    }

    public function deleteRoom($id){
        $this->handle(function () use ($id) {
            if (!$this->service->roomExists($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Room not found.']);
                return;
            }

            $this->service->deleteRoom($id);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Room deleted successfully.']);
        });
    }

}
