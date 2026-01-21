<?php
require_once "Vehicle.php";
class Car extends Vehicle {
    private $numberOfDoors;

    public function __construct($brand, $speed, $numberOfDoors) {
        parent::__construct($brand, $speed);
        $this->numberOfDoors = $numberOfDoors;
    }

    public function openTrunk() {
        echo "Car trunk opened<br>";
    }

    public function displayInfo() {
        parent::displayInfo();
        echo "Number of Doors: " . $this->numberOfDoors . "<br>";
    }
}
?>
