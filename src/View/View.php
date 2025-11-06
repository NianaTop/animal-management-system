<?php
class View {
    private $title;
    private $content;
    private $menu;
    public function __construct(Router $routeur) {
        $this->routeur=$routeur;
        $this->title = "";
        $this->content = "";
        $this->liste="";
        $this->menu = [
            ['url' => 'site.php', 'texte' => 'Accueil'],
            ['url' => 'site.php?action=listeAnimaux', 'texte' => 'Liste des animaux']
        ];

    }


  public function prepareTestPage(){
        if ($this->title == "" && $this->content == "") {
            $this->title = "SITE SUR LES ANIMAUX";
           
            foreach($this->menu as $tab){
            $url=$tab["url"];
            $texte=$tab["texte"];
            $this->content.="<li><a href=$url>".$texte."</a></li>";
        }
        }
    }

 public function  prepareAnimalPage(Animal $animal){
        $this->prepareTestPage();
        $this->title = "Page sur ".$animal->getName();
        $this->content.= $animal->getName()." est un animal de l'espèce ".$animal->getSpecies()." et a ".$animal->getAge()." ans.";
    }


    public function render(){
        echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$this->title}</title>
</head>
<body>
    <h1>{$this->title}</h1>
    <p>{$this->content}</p>
     <p>{$this->liste}</p>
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
        $this->liste.="<ul>";
        foreach($animals as $id => $animal){
            $url=$this->routeur->getAnimalURL($id);
            $this->liste.="<li><a href=$url>".$animal->getName()."</a></li>";
        }
        $this->liste.="</ul>";
    } 

   public function prepareDebugPage($variable) {
	$this->title = 'Debug';
	$this->content = '<pre>'.htmlspecialchars(var_export($variable, true)).'</pre>';
}

}
