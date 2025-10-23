<?php
class Controller{
    public function __construct(View $view) {
        $this->view = $view;
        $this->animalsTab=array(
                            'medor' => new Animal('Médor', 'chien',2),
                            'felix' => new Animal('Félix', 'chat',1),
                            'denver' => new Animal('Denver', 'dinosaure',150),
                        );
    }

    public function showInformation($id) {
        foreach($this->animalsTab as $idAnimal => $animal){
            if($id==$idAnimal){
                  $this->view->prepareAnimalPage($animal); 
                return;
                }
        }
         $this->view->prepareUnknownAnimalPage(); 
	  
    }

      public function showList(){
        $this->view->prepareListPage( $this->animalsTab);
    }
}