<?php 

namespace solid\SRP;

class Roote
{
    private $source;
    private $destination;
    private $distance;
    public function __construct($source, $destination, $distance)
    {
        $this->source = $source;
        $this->destination = $destination;
        $this->distance = $distance;
    }

    public function getSource()
    {
        return $this->source;
    }
    public function setSource($source)
    {
        $this->source = $source;
    }
    public function getDestination()
    {
        return $this->destination;
    }
    public function setDestination($destination)
    {
        $this->destination = $destination;
    }
    public function getDistance()
    {
        return $this->distance;
    }
    public function setDistance($distance)
    {
        $this->distance = $distance;
    }
}
