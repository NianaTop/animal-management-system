<?php
/*
 * On indique que les chemins des fichiers qu'on inclut
 * seront relatifs au répertoire src.
 */
set_include_path("./src");
require_once("View/View.php");

require_once("control/Controller.php");
require_once("model/Animal.php");
require_once("model/AnimalStorage.php");
require_once("model/AnimalStorageStub.php");
require_once("model/AnimalStorageSession.php");
require_once("model/AnimalBuilder.php");
require_once("model/AnimalStorageMySQL.php");
/* Inclusion des classes utilisées dans ce fichier */
require_once("Router.php");
require_once("ApiRouter.php");
session_name("AnimalStorageSession");
session_start();
/*
 * Cette page est simplement le point d'arrivée de l'internaute
 * sur notre site. On se contente de créer un routeur
 * et de lancer son main.
 */
require_once('../../../private/mysql_config.php');
  if (!isset($pdo) || !($pdo instanceof PDO)) {
            throw new Exception("Connexion PDO non établie");
        }
        
$AnimalStorage = new AnimalStorageMySQL($pdo);
$router = new Router();
$router->main($AnimalStorage );
?>