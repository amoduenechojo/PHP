<?php

require_once "config/Database.php";

class ReservationRepository {

    private $connection;

    public function __construct(?PDO $connection = null) {

        $this->connection = $connection ?? (new Database())->connect();
    }



    public function getAllReservations(){

        $sql = "SELECT * FROM reservations";

        $statement = $this->connection->prepare($sql);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }



    public function getReservationById($id){

        $sql = "SELECT * FROM reservations WHERE id = :id";

        $statement = $this->connection->prepare($sql);
        $statement->bindParam(":id", $id);
        $statement->execute();

        return $statement->fetch(PDO::FETCH_ASSOC);
    }



    public function hasOverlappingReservation($roomId, $checkInDate, $checkOutDate, $excludeReservationId = null){

        $sql = "SELECT COUNT(*) FROM reservations
                WHERE room_id = :room_id
                  AND status != :cancelled_status
                  AND check_in_date < :check_out_date
                  AND check_out_date > :check_in_date";

        if ($excludeReservationId !== null) {
            $sql .= " AND id != :exclude_id";
        }

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":room_id", $roomId);
        $statement->bindValue(":cancelled_status", ReservationStatus::CANCELLED->value);
        $statement->bindParam(":check_out_date", $checkOutDate);
        $statement->bindParam(":check_in_date", $checkInDate);

        if ($excludeReservationId !== null) {
            $statement->bindParam(":exclude_id", $excludeReservationId);
        }

        $statement->execute();

        return (int) $statement->fetchColumn() > 0;
    }



    public function createReservation($data){

        $sql = "INSERT INTO reservations (guest_id, room_id, check_in_date, check_out_date, status)
                VALUES(:guest_id, :room_id, :check_in_date, :check_out_date, :status)";

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":guest_id", $data["guest_id"]);
        $statement->bindParam(":room_id", $data["room_id"]);
        $statement->bindParam(":check_in_date", $data["check_in_date"]);
        $statement->bindParam(":check_out_date", $data["check_out_date"]);
        $statement->bindParam(":status", $data["status"]);

        return $statement->execute();
    }



    public function updateReservation($id, $data){

        $sql = "UPDATE reservations
                SET guest_id = :guest_id,
                    room_id = :room_id,
                    check_in_date = :check_in_date,
                    check_out_date = :check_out_date,
                    status = :status
                WHERE id = :id";

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":guest_id", $data["guest_id"]);
        $statement->bindParam(":room_id", $data["room_id"]);
        $statement->bindParam(":check_in_date", $data["check_in_date"]);
        $statement->bindParam(":check_out_date", $data["check_out_date"]);
        $statement->bindParam(":status", $data["status"]);
        $statement->bindParam(":id", $id);

        return $statement->execute();
    }



    public function updateReservationStatus($id, $status){

        $sql = "UPDATE reservations SET status = :status WHERE id = :id";

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":status", $status);
        $statement->bindParam(":id", $id);

        return $statement->execute();
    }



    public function deleteReservation($id){

        $sql = "DELETE FROM reservations WHERE id = :id";

        $statement = $this->connection->prepare($sql);
        $statement->bindParam(":id", $id);

        return $statement->execute();
    }

}
