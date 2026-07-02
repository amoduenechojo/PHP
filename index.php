<?php

require_once "config/Database.php";

try {

    $database = new Database();

    $database->connect();

    echo "Database Connected Successfully";

} catch (PDOException $e) {

    echo $e->getMessage();

}