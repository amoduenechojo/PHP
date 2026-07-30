<?php

    require_once  "config/Database.php";

    class GuestRepository{

        private $connection;


        public function __construct(?PDO $connection = null){

            $this->connection = $connection ?? (new Database())->connect();
        }

        function getAllGuests(){
            $sql = "SELECT * FROM guests";

            $statement = $this->connection->prepare($sql);
            $statement->execute();

            return $statement->fetchAll(PDO::FETCH_ASSOC);
        }



        function getGuestById($id){


            $sql = "SELECT * FROM guests WHERE id = :id";

            $statement = $this->connection->prepare($sql);
            $statement->bindParam(":id", $id);
            $statement->execute();

            return $statement->fetch(PDO::FETCH_ASSOC);
        }

        function getGuestByEmail($email){

            $sql = "SELECT * FROM guests WHERE email = :email";

            $statement = $this->connection->prepare($sql);
            $statement->bindParam(":email", $email);
            $statement->execute();

            return $statement->fetch(PDO::FETCH_ASSOC);
        }

        function createGuest($data){


            $sql = "INSERT INTO guests (name, email, phone)
                    VALUES (:name, :email, :phone)";

            $statement = $this->connection->prepare($sql);

            $statement->bindParam(":name", $data["name"]);
            $statement->bindParam(":email", $data["email"]);
            $statement->bindParam(":phone", $data["phone"]);

            return $statement->execute();
        }


        function updateGuest($id, $data){

          $sql = "UPDATE guests
                SET name = :name,
                    email = :email,
                    phone = :phone

                WHERE id = :id";


            $statement = $this->connection->prepare($sql);
            $statement->bindParam(":name", $data["name"]);
            $statement->bindParam(":email", $data["email"]);
            $statement->bindParam(":phone", $data["phone"]);
            $statement->bindParam(":id", $id);

            return $statement->execute();
        }

        function deleteGuest($id){
            $sql = "DELETE FROM guests WHERE id = :id";

            $deleteStatement = $this->connection->prepare($sql);

            $deleteStatement->bindParam(":id", $id);
            return $deleteStatement->execute();
        }
    }
