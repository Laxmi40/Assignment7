<?php
require_once "car.php";
require_once "motorcycle.php";

$car = new Car("Toyota", 120, 4);
$bike = new Motorcycle("Yamaha", 100, true);

$car->start();
$car->displayInfo();
$car->openTrunk();

echo "<br>";

$bike->start();
$bike->displayInfo();
$bike->doWheelie();
?>
