<?php

class ApiRouter{

    public function main(AnimalStorage $AnimalStoragePassed) {
        
        $apiView = new ApiView();
        $controller = new Controller($apiView, $AnimalStoragePassed);

        
        if (key_exists('collection', $_GET) && $_GET['collection'] === 'animaux'){
            
            // Vérifier si un identifiant spécifique est demandé
            if (key_exists('id', $_GET)){
                $id = $_GET['id'];
            
                $controller->showInformation($id);
            }else{
                // Pas d'identifiant, afficher la liste complète
                $controller->showList();
            }

        }else{
            
            $apiView->render(400, ['error' => 'Collection non supportée ou manquante']);


        }
    }
    

}