<?php 

require_once __DIR__ . '/vendor/autoload.php';


use solid\SRP\Bus;
use solid\SRP\Driver;
use solid\SRP\Roote;

$bus = new Bus('Sa231');
$bus->setNumberOfPassengers(50);
$bus->setColor('Red');
$bus->setMaxSpeed(80);
$bus->setDoors(2);
$driver1 = new Driver('John ', 30, 'INS123456', '123 Main St');
$roote80= new Roote('cario', 'Giza', 80);
$roote90= new Roote('Giza', 'Alex', 90);
$bus->setDriver($driver1);
$bus->setRoote($roote80);
$bus->setRoote($roote90);

var_dump(value: $bus);