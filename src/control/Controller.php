<?php
class Controller{
    public function __construct(View $view, AnimalStorage $animalsTab) {
        $this->view = $view;
        $this->animalStorage=$animalsTab;
    }

    public function showInformation($id) {
       $animal =  $this->animalStorage->read($id);
       if($animal!=null){
            $this->view->prepareAnimalPage($animal); 
       }else{
                $this->view->prepareUnknownAnimalPage(); 
       }
     
	  
    }

      public function showList(){
        $animals =  $this->animalStorage->readAll();
        $this->view->prepareListPage( $animals);
    }

     public function showHomePage(){
        $animals =  $this->animalStorage->readAll();
        $this->view->prepareTestPage( $animals);
    }

      public function createNewAnimal(){
        $this->view->prepareAnimalCreationPage();
    }

 public function saveNewAnimal(array $data){
    $error = '';  
    
    
    if (empty($data["nom"])) {
        $error .= "Le nom est obligatoire. ";
    }
    
    if (empty($data["espece"])) {
        $error .= "L'espèce est obligatoire. ";
    }
    
    if (empty($data["age"]) || !is_numeric($data["age"]) || (int)$data["age"] < 0) {
        $error .= "L'âge doit être un nombre entier supérieur ou égal à 0. ";
    }

    if (!empty($error)) {
        $this->view->prepareAnimalCreationPage($error,$data);
    } else {
        $data['nom'] = htmlspecialchars($data['nom'], ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5, 'UTF-8');
        $data['espece'] = htmlspecialchars($data['espece'],ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5, 'UTF-8');
        $data['age'] = htmlspecialchars($data['age'], ENT_QUOTES|ENT_SUBSTITUTE|ENT_HTML5, 'UTF-8');

        $newAnimal = new Animal($data["nom"], $data["espece"], (int)$data["age"]);
        $id = $this->animalStorage->create($newAnimal);
        $this->view->prepareAnimalPage($newAnimal);
    }
}


}