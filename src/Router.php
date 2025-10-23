<?php

 class Router{

    

    public function main(){   
      $view = new View();
      $controller = new Controller($view);
    // $view->prepareTestPage();
      $controller->showInformation("felixfc");
      $view->render();
     
    }
}