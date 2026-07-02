<?php

class Room
{
    public $id;
    public $roomNumber;
    public $roomType;
    public $price;
    public $isAvailable;

    public function __construct($id, $roomNumber, $roomType, $price, $isAvailable)
    {
        $this->id = $id;
        $this->roomNumber = $roomNumber;
        $this->roomType = $roomType;
        $this->price = $price;
        $this->isAvailable = $isAvailable;
    }
}