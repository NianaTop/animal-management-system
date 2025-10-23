<?php
class AnimalStorageStub implements AnimalStorage{
    public function __construct() {
          $this->animalsTab=array(
                            'medor' => new Animal('Médor', 'chien',2),
                            'felix' => new Animal('Félix', 'chat',1),
                            'denver' => new Animal('Denver', 'dinosaure',150),
                        );
    }

    public function read($id) {
    foreach ($this->animalsTab as $idAnimal => $animal) {
        if ($id === $idAnimal) { 
            return $animal;       
        }
    }
  
    return null;
}

     public function readAll(){
        return  $this->animalsTab;
     }
}