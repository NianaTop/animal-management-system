<?php

 class Router{
    public function main(AnimalStorage  $AnimalStoragepassed){   
      $view = new View($this);
      $AnimalStorage = $AnimalStoragepassed;
      $controller = new Controller($view,$AnimalStorage);

    // $view->prepareTestPage();
      //$controller->showInformation("denver");
      if(key_exists("action",$_GET)){
        switch ($_GET["action"]) {
          case 'listeAnimaux':
            $controller->showList();
            break;
          
          default:
            $controller->showHomePage();
            break;
        }
        
        
      }else{
        $controller->showHomePage();
        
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