<?php
class Controller{
    public function __construct(View $view) {
        $this->view = $view;
        $this->animalsTab=array(
                            'medor' => array('Médor', 'chien'),
                            'felix' => array('Félix', 'chat'),
                            'denver' => array('Denver', 'dinosaure'),
                        );
    }

    public function showInformation($id) {
        foreach($this->animalsTab as $idAnimal => $informations){
            if($id==$idAnimal){
                  $this->view->prepareAnimalPage($informations[0], $informations[1]); 
            }
        }
         $this->view->prepareUnknownAnimalPage(); 
	  
    }
}