<?php

// Typage fort (1ere instruction)
declare(strict_types=1);

// Pour utiliser les sessions
session_start();

// Appel des fichiers necessaires
require_once 'src/Core/ControllerInterface.php';
require_once 'src/Core/Database.php';
require_once 'src/Core/Model.php';
require_once 'src/Controller/CategoryCtrl.php';
require_once 'src/Controller/MovieCtrl.php';
require_once 'src/Controller/UserCtrl.php';
require_once 'src/Model/CategoryModel.php';
require_once 'src/Model/MovieModel.php';
require_once 'src/Model/UserModel.php';
require_once 'src/Service/OmdbService.php';


// Pour recupérer un paramètre comme la superglobale $_GET
$page = filter_input(INPUT_GET, 'page');

// On enregistre un tablé en tant que valeur (tableau associatif). :: permet de cibler la classe
$route = [
    'movie' => MovieCtrl::class,
    'category' => CategoryCtrl::class,
    'user' => UserCtrl::class,
];

$controller = null;

// On compare $page avec les clés de route et qu'on ça match, on instancie une des classes correspondantes de route
foreach ($route as $routeValue => $className) {

    if ($page === $routeValue) {
        $controller = new $className();
        // On appelle la methode manage de la classe instancié qui...
        $controller->manage();
        // dès qu'on trouve, on arrete la boucle
        break;
    }
}
// normalement mettre une redirection page 404 ? 
if ($controller === null) {
    $controller = new MovieCtrl();
    $controller->manage();
}
