<?php
class Animal{
    private string $name,$species;
    private ?string $image; 
    private int $age;
    public function __construct(string $name, string $species, int $age,  $image = null) {
        $this->name = $name;
        $this->species = $species;
        $this->age = $age;
        $this->image = $image;
    }

    public function getName(){return $this->name;}
    public function getSpecies(){return $this->species;}
    public function getAge(){return $this->age;}
    public function getImage() { return $this->image; }
    public function hasImage() {
        return isset($this->image);
    }

    public function getImagePath() {
        if ($this->hasImage()) {
            return  $this->image;
        }
        return null;
    }
}