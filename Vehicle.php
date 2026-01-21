<?php
class Vehicle {
    protected $brand;
    protected $speed;

    public function __construct($brand, $speed) {
        $this->brand = $brand;
        $this->speed = $speed;
    }

    public function start() {
        echo "Vehicle is starting<br>";
    }

    public function stop() {
        echo "Vehicle is stopping<br>";
    }

    public function displayInfo() {
        echo "Brand: " . $this->brand . "<br>";
        echo "Speed: " . $this->speed . " km/h<br>";
    }
}
?>
