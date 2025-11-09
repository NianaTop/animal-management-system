<?php
class AnimalBuilder {
    public const NAME_REF = 'NOM';
    public const SPECIES_REF = 'ESPECE';
    public const AGE_REF = 'AGE';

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

        $newAnimal = new Animal(
            $this->data[self::NAME_REF],
            $this->data[self::SPECIES_REF],
            (int)$this->data[self::AGE_REF]
        );

        return $newAnimal;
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
