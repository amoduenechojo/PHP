<?php

require_once "services/ReservationServices.php";
require_once "controllers/BaseController.php";

class ReservationController extends BaseController {

    private $service;

    public function __construct(?ReservationServices $service = null){
        $this->service = $service ?? new ReservationServices();
    }

    public function getAllReservations(){
        $this->handle(function () {
            $reservations = $this->service->getAllReservations();
            $this->jsonResponse(200, ['success' => true, 'data' => $reservations]);
        });
    }

    public function getReservationById($id){
        $this->handle(function () use ($id) {
            $reservation = $this->service->getReservationById($id);

            if (!$reservation) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Reservation not found.']);
                return;
            }

            $this->jsonResponse(200, ['success' => true, 'data' => $reservation]);
        });
    }

    public function createReservation(){
        $this->handle(function () {
            $data = $this->getRequestBody();
            $this->service->createReservation($data);
            $this->jsonResponse(201, ['success' => true, 'message' => 'Reservation created successfully.']);
        });
    }

    public function updateReservation($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getReservationById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Reservation not found.']);
                return;
            }

            $data = $this->getRequestBody();
            $this->service->updateReservation($id, $data);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Reservation updated successfully.']);
        });
    }

    public function confirmReservation($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getReservationById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Reservation not found.']);
                return;
            }

            $this->service->confirmReservation($id);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Reservation confirmed successfully.']);
        });
    }

    public function cancelReservation($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getReservationById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Reservation not found.']);
                return;
            }

            $this->service->cancelReservation($id);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Reservation cancelled successfully.']);
        });
    }

    public function deleteReservation($id){
        $this->handle(function () use ($id) {
            if (!$this->service->getReservationById($id)) {
                $this->jsonResponse(404, ['success' => false, 'message' => 'Reservation not found.']);
                return;
            }

            $this->service->deleteReservation($id);
            $this->jsonResponse(200, ['success' => true, 'message' => 'Reservation deleted successfully.']);
        });
    }

}
