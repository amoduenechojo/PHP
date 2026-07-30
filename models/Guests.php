<?php

class Guests{

    public $id;
    public $name;
    public $email;
    public $phoneNumber;

    public function __construct($id, $name, $email, $phoneNumber){
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->phoneNumber = $phoneNumber;
    }

    public function getId(){
        return $this->id;
    }


    public function getName(){
        return $this->name;
    }


    public function getEmail(){
        return $this->email;
    }

    public function getPhoneNumber(){
        return $this->phoneNumber;
    }

    public function setPhoneNumber($phoneNumber){
        $this->phoneNumber = $phoneNumber;
    }
    
}

