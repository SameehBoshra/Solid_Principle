<?php 
namespace solid\SRP;

class Driver
{
    private $name;
    private $age;
    private $inSureanceNumber;
    private $address;
   public function __construct($name, $age, $inSureanceNumber, $address)
    {
        $this->name = $name;
        $this->age = $age;
        $this->inSureanceNumber = $inSureanceNumber;
        $this->address = $address;
    }

    public function getName()
    {
        return $this->name;
    }

    public function setName($name)
    {
        $this->name = $name;
    }

    public function getAge()
    {
        return $this->age;
    }

    public function setAge($age)
    {
        $this->age = $age;
    }

    public function getInSureanceNumber()
    {
        return $this->inSureanceNumber;
    }

    public function setInSureanceNumber($inSureanceNumber)
    {
        $this->inSureanceNumber = $inSureanceNumber;
    }

    public function getAddress()
    {
        return $this->address;
    }

    public function setAddress($address)
    {
        $this->address = $address;
    }
}