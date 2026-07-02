<?php

    require_once "config/Database.php";

    class GuestRepository
    {
        private $connection;

        public function __construct()
        {
            $database = new Database();
            $this->connection = $database->connect();
        }

        public function getAllGuests()
        {
            $sql = "SELECT * FROM guests";

            $stmt = $this->connection->query($sql);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

?>