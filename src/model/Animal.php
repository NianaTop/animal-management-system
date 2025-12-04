<?php
class Animal{
    private string $name,$species,$image;
    private int $age;
    public function __construct(string $name, string $species, int $age) {
        $this->name = $name;
        $this->species = $species;
        $this->age = $age;
    }

    public function getName(){return $this->name;}
    public function getSpecies(){return $this->species;}
    public function getAge(){return $this->age;}
}