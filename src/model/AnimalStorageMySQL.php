<?php

require_once("model/Animal.php");
require_once("model/AnimalStorage.php");

class AnimalStorageMySQL implements AnimalStorage {
    private $pdo;

    public function __construct(PDO $pdo) {
       
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);  }
    
   public function read($id) {
    $stmt = $this->pdo->prepare("SELECT * FROM animals WHERE id = :id");
    $stmt->execute(array(':id' => $id));
    
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $stmt->closeCursor();
    
    if (!$row) {
        return null;
    }
    
    return new Animal(
        $row['name'],
        $row['species'],
        $row['age'],
        $row['image'],
    );
}
    
    public function readAll() {
        // $stmt = $this->pdo->query("SELECT * FROM animal");
        
        $stmt = $this->pdo->query("SELECT * FROM animals");
        
        $animals = array();
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $animal = new Animal(
                $row['name'],
                $row['species'],
                $row['age'],
                $row['image'],
            );
            $animals[$row['id']] = $animal;
        }
        
        $stmt->closeCursor();
        return $animals;
    }
    
    public function create(Animal $a) {
        $stmt = $this->pdo->prepare(
            "INSERT INTO animals (name, species, age, image) 
             VALUES (:nom, :espece, :age, :image)"
        );
        
        $stmt->execute(array(
            ':nom' => $a->getName(),
            ':espece' => $a->getSpecies(),
            ':age' => $a->getAge(),
            ':image' => $a->getImage()
        ));
        
        return $this->pdo->lastInsertId();
    }
    
    public function delete($id) {
        throw new Exception("not implemented yet");
    }
    
    public function update($id, Animal $a) {
        throw new Exception("not implemented yet");
    }
}