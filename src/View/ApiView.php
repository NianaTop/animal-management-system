<?php

class ApiView{
    
    
    public function __construct(){
        // Définir l'en-tête Content-Type pour indiquer que la réponse est du JSON
        header('Content-Type: application/json');

    }

    
    public function prepareListPage(array $animals){
        $data = [];
        foreach ($animals as $id => $animal) {
            $data[] = [
                'id' => $id,
                'nom' => $animal->getName(),
            ];
        }
        $this->render(200, $data);

    }

    
    public function prepareAnimalPage(Animal $animal){
        $data = [
            'nom' => $animal->getName(),
            'espece' => $animal->getSpecies(),
            'age' => $animal->getAge(),
        ];
        
        $this->render(200, $data);
    }

    
    public function prepareUnknownAnimalPage(){
        $data = [
            'error' => 'Animal inconnu',
        ];
        $this->render(404, $data);


    }
    public function prepareTestPage($animals){}
    public function prepareAnimalCreationPage(AnimalBuilder $animal = null){}
    public function displayAnimalCreationSuccess($id){}

    
    public  function render(int $httpCode, array $data){
        // Envoie le code de statut HTTP approprié
        http_response_code($httpCode);
        // Affiche la représentation JSON
        echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }


    
    
}