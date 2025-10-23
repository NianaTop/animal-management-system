<?php
class View {
    private $title;
    private $content;

    public function __construct() {
        $this->title = "";
        $this->content = "";
    }


  public function prepareTestPage(){
        if ($this->title == "" && $this->content == "") {
            $this->title = "Titre préparé";
            $this->content = "Contenu préparé";
        }
    }

 public function  prepareAnimalPage(Animal $animal){
        $this->title = "Page sur ".$animal->getName();
        $this->content = $animal->getName()." est un animal de l'espèce ".$animal->getSpecies()." et a ".$animal->getAge()." ans.";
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
</body>
</html>
HTML;
    }

   
   public function  prepareUnknownAnimalPage(){
        $this->title = "ERREUR";
        $this->content = "Animal Inconnu";
    }

}
