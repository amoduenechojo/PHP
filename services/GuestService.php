<?php

require_once "repositories/GuestRepository.php";
require_once "exceptions/ValidationException.php";


class GuestService{

    private $repository;

    public function __construct(?GuestRepository $repository = null){
        $this->repository = $repository ?? new GuestRepository();
    }


    public function getAllGuests(){
        return $this->repository->getAllGuests();
    }


    public function getGuestById($id){
        return $this->repository->getGuestById($id);
    }

    public function createGuest($data){
        $this->validate($data);

        $existing = $this->repository->getGuestByEmail($data["email"]);
        if ($existing) {
            throw new ValidationException("A guest with this email already exists.");
        }

        return $this->repository->createGuest($data);
    }

    public function updateGuest($id, $data){
        $this->validate($data);

        $existing = $this->repository->getGuestByEmail($data["email"]);
        if ($existing && (int) $existing["id"] !== (int) $id) {
            throw new ValidationException("A guest with this email already exists.");
        }

        return $this->repository->updateGuest($id, $data);
    }

    public function deleteGuest($id){
        return $this->repository->deleteGuest($id);
    }

    private function validate($data){
        if (empty($data["name"])) {
            throw new ValidationException("Guest name is required.");
        }

        if (empty($data["email"]) || !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            throw new ValidationException("A valid guest email is required.");
        }

        if (empty($data["phone"])) {
            throw new ValidationException("Guest phone number is required.");
        }
    }

}
