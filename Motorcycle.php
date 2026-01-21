<?php
require_once "Vehicle.php";
class Motorcycle extends Vehicle {
    private $hasCarrier;

    public function __construct($brand, $speed, $hasCarrier) {
        parent::__construct($brand, $speed);
        $this->hasCarrier = $hasCarrier;
    }

    public function doWheelie() {
        echo "Motorcycle is doing a wheelie!<br>";
    }

    public function displayInfo() {
        parent::displayInfo();
        echo "Carrier Available: " . ($this->hasCarrier ? "Yes" : "No") . "<br>";
    }
}
?>
