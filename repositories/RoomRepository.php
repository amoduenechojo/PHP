<?php

require_once "config/Database.php";

class RoomRepository{

    private $connection;


    public function __construct(?PDO $connection = null){

        $this->connection = $connection ?? (new Database())->connect();
    }


    function getAllRooms(){

        $sql = "SELECT * FROM rooms";

        $statement = $this->connection->prepare($sql);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }


    function getRoomById($id){

        $sql = "SELECT * FROM rooms WHERE id = :id";

        $statement = $this->connection->prepare($sql);
        $statement->bindParam(":id", $id);
        $statement->execute();

        return $statement->fetch(PDO::FETCH_ASSOC);
    }


    function getRoomByNumber($roomNumber){

        $sql = "SELECT * FROM rooms WHERE room_number = :room_number";

        $statement = $this->connection->prepare($sql);
        $statement->bindParam(":room_number", $roomNumber);
        $statement->execute();

        return $statement->fetch(PDO::FETCH_ASSOC);
    }


    function getAvailableRooms(){

        $sql = "SELECT * FROM rooms WHERE status = :status";

        $statement = $this->connection->prepare($sql);
        $statement->bindValue(":status", RoomStatus::AVAILABLE->value);
        $statement->execute();

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }



    function createRoom($data){
        $sql = "INSERT INTO rooms (room_number, room_type, price, status)
                VALUES (:room_number, :room_type, :price, :status)";

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":room_number", $data["room_number"]);
        $statement->bindParam(":room_type", $data["room_type"]);
        $statement->bindParam(":price", $data["price"]);
        $statement->bindParam(":status", $data["status"]);

        return $statement->execute();
    }



    function updateRoom($id, $data){

        $sql = "UPDATE rooms
                SET room_number = :room_number,
                    room_type = :room_type,
                    price = :price,
                    status = :status
                WHERE id = :id";

        $statement = $this->connection->prepare($sql);

        $statement->bindParam(":room_number", $data["room_number"]);
        $statement->bindParam(":room_type", $data["room_type"]);
        $statement->bindParam(":price", $data["price"]);
        $statement->bindParam(":status", $data["status"]);
        $statement->bindParam(":id", $id);

        return $statement->execute();
    }



    function deleteRoom($id){

        $sql = "DELETE FROM rooms WHERE id = :id";

        $statement = $this->connection->prepare($sql);
        $statement->bindParam(":id", $id);

        return $statement->execute();
    }


}
