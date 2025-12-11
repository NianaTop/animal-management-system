<?php
class View {
    private $title;
    private $content;
    private $menu;
    private $menuContent;
    private $feedback;
    public function __construct(Router $routeur, $feedback) {
        $this->routeur=$routeur;
        $this->feedback=$feedback;
        $this->title = "";
        $this->content = "";
        $this->liste="";
        $this->menuContent="";
        $this->menu = [
            ['url' => $this->routeur->getHomePageUrl(), 'texte' => 'Accueil'],
            ['url' => $this->routeur->getListPageUrl(), 'texte' => 'Liste des animaux'],
            ['url' =>  $this->routeur->getAnimalCreationURL(), 'texte' => 'creer un nouveau animal'],
            ['url' =>  $this->routeur->getAnimalSaveURL(), 'texte' => 'recevoir les donnees']
        ];

    }
    

  public function prepareTestPage(){
        foreach($this->menu as $tab){
            if( $texte=$tab["texte"]!='recevoir les donnees'){
                 $url=$tab["url"];
            $texte=$tab["texte"];
            $this->menuContent.="<a href=$url>".$texte."</a>     ";
            }
           
        }
        if ($this->title == "" && $this->content == "") {
            $this->title = "SITE SUR LES ANIMAUX";
           
         $this->content .= "BIENVENU";  
        }
    }

public function prepareAnimalPage(Animal $animal){
    $this->title = "Page sur ".$animal->getName(); 
    $this->content = $animal->getName()." est un animal de l'espèce ".$animal->getSpecies()." et a ".$animal->getAge()." ans.";
    $imagePath = $animal->getImagePath();
    
    if (!empty($imagePath) && file_exists($imagePath)) {
        $this->content .= "<br><img src='".$imagePath."' alt='".$animal->getName()."' style='max-width: 300px;'>";
    } else {
        $this->content .= "<br><p>Pas d'image disponible pour cet animal</p>";
    }
}



    public function render(){
        echo <<<HTML
<!DOCTYPE html> 
<html lang="fr"> 
    <head> 
        <meta charset="UTF-8"> 
        <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
        <title>{$this->title}</title> 
       <Style>body {
    font-family: Arial, sans-serif;
    background-color: #f7f1e1; 
    color: #5f4b3b;
    margin: 0;
    padding: 0;
}

header {
    background-color: #5f4b3b;
    color: #f7f1e1;*
    padding: 20px 0;
    text-align: center;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

nav {
    background-color: #d9c7a1;
    overflow: hidden;
}

nav a {
    color: #5f4b3b;
    padding: 14px 20px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
}

nav a:hover {
    background-color: #b79a7e; 
    color: #f7f1e1; 
}

section {
    padding: 20px;
    margin-top: 20px;
    background-color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
    border-radius: 8px;
}

h1 {
    color: #070605ff;
    font-size: 2.5em;
    margin-bottom: 20px;
}

p {
    line-height: 1.6;
    font-size: 1.1em;
}

.animal-list ul {
    list-style-type: none;
    padding: 0;
}

.animal-list li {
    margin: 10px 0;
}

.animal-list a {
    text-decoration: none;
    color: #5f4b3b; 
    font-weight: bold;
}

.animal-list a:hover {
    text-decoration: underline;
    color: #b79a7e;
}

form {
    background-color: #f7f1e1; 
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    max-width: 400px;
    margin: 20px auto;
    border: 1px solid #d9c7a1;
}

form input[type="text"] {
    width: 100%;
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #d9c7a1; 
    border-radius: 4px;
    background-color: #fff;
    color: #5f4b3b;
}

form input[type="submit"] {
    background-color: #5f4b3b; 
    color: white;
    padding: 12px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    width: 100%;
}

form input[type="submit"]:hover {
    background-color: #b79a7e; 
}

.error {
    color: #e74c3c;
    font-size: 1.1em;
    margin-top: 10px;
    font-weight: bold;
}


.feedback {
    color: #27ae60; 
    font-size: 1.2em;
    font-weight: bold;
    margin-top: 20px;
}
  </Style>
        </head> 
        <body> 

            <header> 
                <h1>{$this->title}</h1> 
                <p>{$this->feedback}</p>
            </header> 
            <nav> {$this->menuContent} </nav> 
            <section> 
                <div class="error">{$this->content}</div> 
                <div class="animal-list">{$this->liste}</div> 
            </section> 
        </body> 
                </html>
HTML;
    }

   
   public function  prepareUnknownAnimalPage(){
        $this->title = "ERREUR";
        $this->content = "Animal Inconnu";
    }


    public function prepareListPage(array $animals){
        $this->prepareTestPage();
         $this->liste.="<ol>";
        $this->content="";
        foreach($animals as $id => $animal){
            $url=$this->routeur->getAnimalURL($id);
            $this->liste.="<li><a href=$url>".$animal->getName()."</a></li>";
        }
        $this->liste.="</ol>";
    } 

   public function prepareDebugPage($variable) {
	$this->title = 'Debug';
	$this->content = '<pre>'.htmlspecialchars(var_export($variable, true)).'</pre>';
}

  /* public function prepareCreationErrorPage($data) {
    $url=$this->routeur->getAnimalSaveURL();
	$this->title = 'Error';
	$this->content = "L'animal doit avoir un nom, un espece et un age superieur ou agale a 0";
 
$this->content.=$form;
}
*/

public function prepareAnimalCreationPage(AnimalBuilder $animal = null) {
    $this->prepareTestPage();
    $url = $this->routeur->getAnimalSaveURL();
    $errorDisplay = '';
    
    if ($animal != null) {
        $error = $animal->getError();
        $data = $animal->getData();
        if (!empty($error)) {
            $errorDisplay = "<div class='error'>$error</div>";
        }
    }

    $name = htmlspecialchars($data[AnimalBuilder::NAME_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    $espece = htmlspecialchars($data[AnimalBuilder::SPECIES_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    $age = htmlspecialchars($data[AnimalBuilder::AGE_REF] ?? '', ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    
    $champName = AnimalBuilder::NAME_REF;
    $champSpecies = AnimalBuilder::SPECIES_REF;
    $champAge = AnimalBuilder::AGE_REF;
    $champImage = AnimalBuilder::IMAGE_REF ;
$form = <<<form
    <form action="$url" method="post" enctype="multipart/form-data">
        <label for="{$champName}">{$champName} : </label>
        <input type="text" name="{$champName}" value="{$name}"><br>
        
        <label for="{$champSpecies}">{$champSpecies} : </label>
        <input type="text" name="{$champSpecies}" value="{$espece}"><br>
        
        <label for="{$champAge}">{$champAge} : </label>
        <input type="text" name="{$champAge}" value="{$age}"><br>
        
        <label for={$champImage}>{$champImage}: </label>
        <input type="file" name={$champImage} accept="image/*"><br>

        <input type="submit" value="Créer">
    </form>
    $errorDisplay
form;


    $this->title = "Créer un nouvel animal";
    $this->content = $form;

}
    public function displayAnimalCreationSuccess($id){
        $url=$this->routeur->getAnimalURL($id);
        $feedback="creation d'un nouveau animal reussi";
        $this->routeur->postRedirect($url, $feedback);
    }

}
