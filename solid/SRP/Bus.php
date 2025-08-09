<?php 
namespace solid\SRP;
class Bus
{
/**
 * Summary of busNumber
 * @var string
 */
private $busNumber; 
/**
 * Summary of numberOfPassengers
 * @var int
 */
private $numberOfPassengers;
/**
 * Summary of color
 * @var string
 */
private $color;
/**
 * Summary of maxSpeed
 * @var int
 */
private $maxSpeed;
/**
 * Summary of doors
 * @var int
 */
private $doors;
/**
 * Summary of driver
 * @var object
 */
private $driver;
/**
 * Summary of roote
 * @var object
 */
private $roote;

    public function __construct( $busNumber)
    {
        $this->busNumber = $busNumber;
    
    }
  


    public function getBusNumber()
    {
        return $this->busNumber;
    }
    public function setBusNumber($busNumber)
    {
        $this->busNumber = $busNumber;
    }
    public function getNumberOfPassengers()
    {
        return $this->numberOfPassengers;
    }
    public function setNumberOfPassengers($numberOfPassengers)
    {
        $this->numberOfPassengers = $numberOfPassengers;
    }
    public function getColor()
    {
        return $this->color;
    }
    public function setColor($color)
    {
        $this->color = $color;
    }
    public function getMaxSpeed()
    {
        return $this->maxSpeed;
    }
    public function setMaxSpeed($maxSpeed)
    {
        $this->maxSpeed = $maxSpeed  . ' km/h';
    }
    public function getDoors()
    {
        return $this->doors;
    }
    public function setDoors($doors)
    {
        $this->doors = $doors;
    }

    public function getDriver()
    {
        return $this->driver;
    }
    public function setDriver(Driver $driver)
    {
        $this->driver = $driver;
    }
    public function getRoote()
    {
        return $this->roote;
    }
    public function setRoote(Roote $roote)
    {
        $this->roote = $roote;
    }
}