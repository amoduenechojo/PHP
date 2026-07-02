<?php

class Database
{
    private $host = "localhost";
    private $dbname = "hotel_management";
    private $username = "root";
    private $password = "";

    public function connect()
    {
        return new PDO(
            "mysql:host=$this->host;dbname=$this->dbname",
            $this->username,
            $this->password
        );
    }
}