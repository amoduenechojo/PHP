<?php

require_once "config/Database.php";

class RoomRepository
{
    private $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAllRooms()
    {
        $sql = "SELECT * FROM rooms";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRoomById($id)
    {
        $sql = "SELECT * FROM rooms WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createRoom($data)
    {
        $sql = "INSERT INTO rooms (room_number, room_type, price, status)
                VALUES (:room_number, :room_type, :price, :status)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":room_number", $data["room_number"]);
        $stmt->bindParam(":room_type", $data["room_type"]);
        $stmt->bindParam(":price", $data["price"]);
        $stmt->bindParam(":status", $data["status"]);

        return $stmt->execute();
    }

    public function updateRoom($id, $data)
    {
        $sql = "UPDATE rooms
                SET room_number = :room_number,
                    room_type = :room_type,
                    price = :price,
                    status = :status
                WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(":room_number", $data["room_number"]);
        $stmt->bindParam(":room_type", $data["room_type"]);
        $stmt->bindParam(":price", $data["price"]);
        $stmt->bindParam(":status", $data["status"]);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function deleteRoom($id)
    {
        $sql = "DELETE FROM rooms WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function getAvailableRooms()
    {
        $sql = "SELECT * FROM rooms WHERE status = 'Available'";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}