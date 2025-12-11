<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");
require_once("View/ApiView.php"); 
require_once("control/Controller.php");
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");
require_once("model/AnimalStorageStub.php");
require_once("model/AnimalStorageSession.php");
require_once("model/AnimalStorageMySQL.php"); 

/* Inclusion des classes utilisées dans ce fichier */
require_once("ApiRouter.php"); 
session_name("AnimalStorageSession");
session_start();

/*
 * Initialisation de la connexion à la base de données
 */
require_once('../../../private/mysql_config.php');
  if (!isset($pdo) || !($pdo instanceof PDO)) {
            // Rendre une erreur JSON si la connexion échoue
            header('Content-Type: application/json');
            http_response_code(500);
            echo json_encode(['error' => 'Erreur de connexion à la base de données.']);
            exit;
        }
        
$AnimalStorage = new AnimalStorageMySQL($pdo);
 

$router = new ApiRouter();
$router->main($AnimalStorage);


?>