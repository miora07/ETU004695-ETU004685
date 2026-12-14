<?php

use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Page d'accueil
Flight::route('GET /', function() {
    Flight::render('/index');
});

require_once __DIR__ . '/../Models/fonction.php';
require_once __DIR__ . '/../Controllers/userController.php';

Flight::route('GET /livreurs', function() {
    (new userController())->index();
});

Flight::route('GET /tournee', function() {
    Flight::render('tourne/form', ['motos' => getMotos()]);
});

Flight::set('flight.debug',true);