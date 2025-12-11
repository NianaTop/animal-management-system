<?php
class AnimalBuilder {
    public const NAME_REF = 'NOM';
    public const SPECIES_REF = 'ESPECE';
    public const AGE_REF = 'AGE';
    public const IMAGE_REF = 'IMAGE';

    private array $data;
    private string $error;

    public function __construct(array $data) {
        $this->data = $data;
        $this->error = '';
    }

    public function getData() {
        return $this->data;
    }

    public function getError() {
        return $this->error;
    }

    public function createAnimal() {
        $this->data[self::NAME_REF] = htmlspecialchars($this->data[self::NAME_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $this->data[self::SPECIES_REF] = htmlspecialchars($this->data[self::SPECIES_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $this->data[self::AGE_REF] = htmlspecialchars($this->data[self::AGE_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $imagePath = $this->handleImageUpload();  

        $newAnimal = new Animal(
            $this->data[self::NAME_REF],
            $this->data[self::SPECIES_REF],
            (int)$this->data[self::AGE_REF],
              $imagePath
        );

        return $newAnimal;
    }

     private function handleImageUpload() {
        if (isset($_FILES[self::IMAGE_REF])  && $_FILES[self::IMAGE_REF]['error'] === UPLOAD_ERR_OK) {
           $uploadDirectory = "./uploads/"; 
        // if (!is_dir($uploadDirectory)) {
        //     mkdir($uploadDirectory, 0755, true);  
        // }
           
            $imageName = basename($_FILES[self::IMAGE_REF]['name']);


        $imageName = preg_replace('/[^a-zA-Z0-9-_\.]/', '_', $imageName);

        $imagePath = $uploadDirectory . $imageName;

            $imageType = mime_content_type($_FILES[self::IMAGE_REF]['tmp_name']);
            if (in_array($imageType, ['image/jpeg', 'image/png', 'image/gif']) && $_FILES[self::IMAGE_REF]['size'] <= 2 * 1024 * 1024) {
                
                if (move_uploaded_file($_FILES[self::IMAGE_REF]['tmp_name'], session_id()."up.png")) {
                    return $imagePath;  
                } else {
                  
                    $this->error .= "Erreur lors de l'upload de l'image. ";
                    return null;
                }
            } else {
               
                $this->error .= "Le fichier n'est pas une image valide ou est trop volumineux. ";
                return null;
            }
        } else {

            return null;
        }
    }

    public function isValid() {
        if (empty($this->data[self::NAME_REF])) {
            $this->error .= "Le nom est obligatoire. ";
        }

        if (empty($this->data[self::SPECIES_REF])) {
            $this->error .= "L'espèce est obligatoire. ";
        }

        if (empty($this->data[self::AGE_REF]) || !is_numeric($this->data[self::AGE_REF]) || (int)$this->data[self::AGE_REF] < 0) {
            $this->error .= "L'âge doit être un nombre entier supérieur ou égal à 0. ";
        }

       

        return $this->error === '';
    }
}
