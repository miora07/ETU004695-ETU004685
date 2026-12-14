<?php

use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Page d'accueil
Flight::route('GET /', function() {
    Flight::render('/index');
});

Flight::route('GET /tournee', function() {
    Flight::render('tourne/form');
});

Flight::set('flight.debug',true);