<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Protégées (connexion requise)
require_DIR_ . '/../vendor/autoload.php';
require _DIR_ . '/../app/config/route.php';

Flight::route('GET /' , function(){
    Flight::rendre('index');
});

Flight::start();