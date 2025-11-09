<?php

 class Router{
    public function main(AnimalStorage  $AnimalStoragepassed){ 
      $feedback="";

        if (isset($_SESSION['feedback'])) {
          $feedback=$_SESSION['feedback'];
            unset($_SESSION['feedback']);  
        }  
      $view = new View($this,$feedback);
      $AnimalStorage = $AnimalStoragepassed;
      $controller = new Controller($view,$AnimalStorage);

    // $view->prepareTestPage();
      //$controller->showInformation("denver");
      if(key_exists("action",$_GET)){
        switch ($_GET["action"]) {
          case 'listeAnimaux':
            $controller->showList();
            break;
          case 'nouveau':
            $controller->createNewAnimal();
            break;
          case 'sauverNouveau':
            $controller->saveNewAnimal($_POST);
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

        public function getHomePageUrl(){
        return "site.php";
      }

        public function getListPageUrl(){
        return "site.php?action=listeAnimaux";
      }


       public function getAnimalCreationURL(){
        return " site.php?action=nouveau";
      }

       public function getAnimalSaveURL(){
        return "site.php?action=sauverNouveau";
      }

      public function postRedirect($url, $feedback){
        $_SESSION['feedback']=$feedback;
        header("HTTP/1.1 303 See Other");
        header("Location: $url");
      }

}