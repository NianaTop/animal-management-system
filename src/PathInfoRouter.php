<?php

class PathInfoRouter {
    
    public function main(AnimalStorage $AnimalStoragepassed) { 
        $feedback = "";
        
        if (isset($_SESSION['feedback'])) {
            $feedback = $_SESSION['feedback'];
            unset($_SESSION['feedback']);  
        }  
        
        $view = new View($this, $feedback);
        $AnimalStorage = $AnimalStoragepassed;
        $controller = new Controller($view, $AnimalStorage);
        
       
        $path = $_SERVER['PATH_INFO'] ?? '';
        
     
        $path = trim($path, '/');
        
    
        if (empty($path)) {
            $controller->showHomePage();
            $view->render();
            return;
        }
        
      
        $parts = explode('/', $path);
        $firstSegment = $parts[0];
        
        
        switch ($firstSegment) {
            case 'liste':
                $controller->showList();
                break;
                
            case 'nouveau':
                $controller->createNewAnimal();
                break;
                
            case 'sauverNouveau':
               $controller->saveNewAnimal($_POST);
            break;
            default:
    
                $controller->showInformation($firstSegment);
                break;
        }
        
        $view->render();      
    }
    
    public function getAnimalURL($id) {
        return "site.php/" . urlencode($id);
    }
    
    public function getHomePageUrl() {
        return "site.php";
    }
    
    public function getListPageUrl() {
        return "site.php/liste";
    }
    
    public function getAnimalCreationURL() {
        return "site.php/nouveau";
    }
    
    public function getAnimalSaveURL() {
        return "site.php/sauvegarder";
    }
    
    public function postRedirect($url, $feedback) {
        $_SESSION['feedback'] = $feedback;
        header("HTTP/1.1 303 See Other");
        header("Location: $url");
        exit();
    }
}