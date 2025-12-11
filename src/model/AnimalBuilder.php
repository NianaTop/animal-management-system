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

    public function createAnimal($imagePath = null) {
        $this->data[self::NAME_REF] = htmlspecialchars($this->data[self::NAME_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $this->data[self::SPECIES_REF] = htmlspecialchars($this->data[self::SPECIES_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
        $this->data[self::AGE_REF] = htmlspecialchars($this->data[self::AGE_REF], ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
    

        $newAnimal = new Animal(
            $this->data[self::NAME_REF],
            $this->data[self::SPECIES_REF],
            (int)$this->data[self::AGE_REF],
              $imagePath
        );

        return $newAnimal;
    }
    public function handleImageUpload() {
    
        if (!isset($_FILES[self::IMAGE_REF])) {
            return null; 
        }
        
        $file = $_FILES[self::IMAGE_REF];
        
    
        if ($file['error'] === UPLOAD_ERR_NO_FILE) {
            return null; 
        }
        
        
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->addUploadError($file['error']);
            return null;
        }
        
        $uploadDirectory = "uploads/"; 
        
        if (!is_dir($uploadDirectory)) {
            if (!mkdir($uploadDirectory, 0755, true)) {
                $this->error .= "Erreur création dossier upload. ";
                return null;
            }
        }
        
        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $uniqueName = uniqid() . '.' . $extension;
        $imagePath = $uploadDirectory . $uniqueName;
        
    
        $tmpFile = $file['tmp_name'];
        
    
        if (!file_exists($tmpFile)) {
            $this->error .= "Fichier temporaire introuvable. ";
            return null;
        }
        
    
        $imageType = $file['type'];
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        
        if (!$imageType || !in_array($imageType, $allowedTypes)) {
            $this->error .= "Format d'image non valide. Types acceptés: JPEG, PNG, GIF. ";
            return null;
        }
        
    
        if ($file['size'] > 2 * 1024 * 1024) {
            $this->error .= "Image trop grande (max 2Mo). ";
            return null;
        }
        
        if (!move_uploaded_file($tmpFile, $imagePath)) {
            $this->error .= "Erreur lors de l'enregistrement de l'image. ";
            return null;
        }
        
        return $imagePath;
}

    private function addUploadError($errorCode) {
        $errors = [
            1 => 'Fichier trop volumineux .',
            2 => 'Fichier trop volumineux .',
            3 => 'Upload interrompu.',
            4 => 'Aucun fichier sélectionné.',
            6 => 'Dossier temporaire manquant.',
            7 => 'Erreur écriture disque.',
            8 => 'Extension bloquée.'
        ];
        
        $this->error .= $errors[$errorCode] ?? "Erreur upload (code: $errorCode). ";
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
