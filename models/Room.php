<?php

class Room{

    public $id;
    public $roomNumber;
    public RoomType $roomType;
    public $price;
    public RoomStatus $status;

    public function __construct($id, $roomNumber, RoomType $roomType, $price, RoomStatus $status){

        $this->id = $id;
        $this->roomNumber = $roomNumber;
        $this->roomType = $roomType;
        $this->price = $price;
        $this->status = $status;

    }

     function getId(){
        return $this->id;
    }

     function getRoomNumber(){
        return $this->roomNumber;
    }

     function setRoomNumber($roomNumber){
        return $this->roomNumber = $roomNumber;
    }


     function getRoomType(){
        return $this->roomType;
    }

     function setRoomType($roomType){
        return $this->roomType = $roomType;
    }


     function getPrice(){
        return $this->price;
    }

     function setPrice($price){
        return $this->price = $price;
    }

     function getStatus(){
        return $this->status;
    }

     function setStatus(RoomStatus $status){
        return $this->status = $status;
    }

     function isAvailable(){
        return $this->status === RoomStatus::AVAILABLE;
    }
}
