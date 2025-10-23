<?php

 class Router{
    public function main(AnimalStorage  $AnimalStoragepassed){   
      $view = new View($this);
      $AnimalStorage = $AnimalStoragepassed;
      $controller = new Controller($view,$AnimalStorage);

    // $view->prepareTestPage();
      //$controller->showInformation("denver");
      if(key_exists("action",$_GET) && $_GET["action"]= "liste"){
        $controller->showList();
      }
      if(key_exists("voir",$_GET)){
        $controller->showInformation($_GET["voir"]);
      }
      
      $view->render();
      
      
    }

    public function getAnimalURL($id){
        return "site.php?voir=$id";
      }
}