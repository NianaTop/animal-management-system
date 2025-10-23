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

 public function  prepareAnimalPage($name, $species){
        $this->title = "Page sur ".$name;
        $this->content = $name." est un animal de l'espèce ".$species;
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
