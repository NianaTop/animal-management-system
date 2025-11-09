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
   
    
    $animalBuild= new AnimalBuilder($data);
    

    if (!$animalBuild->isValid()) {
        $this->view->prepareAnimalCreationPage($animalBuild);
    } else {
     $newAnimal = $animalBuild->createAnimal();
       $id = $this->animalStorage->create($newAnimal);
       
      $this->view->displayAnimalCreationSuccess($id);
    }
}


}