<?php

class Car{
    //PROPERTIES / FIELDS

    private string $brand;
    private string $color;
    // private $vehicleType = "car";


    //CONSTRUCTOR

    public function __construct(string $brand, string $color = "none"){
        $this->brand = $brand;
        $this->color = $color;
    }

    //GETTER AND SETTER METHODS
    public function getBrand(){
        return $this -> brand;
    }
    public function setBrand(String $brand){
        $this->brand = $brand;
    }

    //METHOD
    public function getCarInfo(){
        return "Brand: " . $this -> brand . ". Color: " . $this -> color;
    }
    
}

$car01 = new Car("BMW","Black");