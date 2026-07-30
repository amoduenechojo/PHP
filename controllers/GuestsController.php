<?php

require_once "services/GuestService.php";
require_once "controllers/BaseController.php";

class GuestsController extends BaseController {

    private $service;

    public function __construct(?GuestService $service = null){
        $this->service = $service ?? new GuestService();
    }

    public function getAllGuests(){
        $this->handle(function () {
            $guests = $this->service->getAllGuests();
            $this->jsonResponse(200, ['success' => true, 'data' => $guests]);
        });
    }

    public function getGuestById($id){
        $this->handle(function () use ($id) {
            $guest = $this->service->getGuestById($id);

            if (!$guest) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Guest not found.']);
                return;
            }

            $this->jsonResponse(200, ['success' => true, 'data' => $guest]);
        });
    }

    public function createGuest(){
        $this->handle(function () {
            $data = $this->getRequestBody();
            $this->service->createGuest($data);
            $this->jsonResponse(201, ['success' => true, 'message' => 'Guest created successfully.']);
        });
    }

    public function updateGuest($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getGuestById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Guest not found.']);
                return;
            }

            $data = $this->getRequestBody();
            $this->service->updateGuest($id, $data);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Guest updated successfully.']);
        });
    }

    public function deleteGuest($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getGuestById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Guest not found.']);
                return;
            }

            $this->service->deleteGuest($id);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Guest deleted successfully.']);
        });
    }

}
