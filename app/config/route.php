<?php
use app\Controllers\MotoController;
require_once __DIR__ . '/../Controllers/MotoController.php';
require_once __DIR__ . '/../Models/fonction.php';
require_once __DIR__ . '/../Controllers/userController.php';




// Page d'accueil
Flight::route('GET /', function() {
    Flight::render('index');
});




Flight::route('GET /livreurs', function() {
    (new userController())->index();
});

Flight::route('GET /tournee', function() {
    Flight::render('tourne/form', ['motos' => getMotos()]);
});

Flight::route('GET /versementMin', function() {
    Flight::render('moto/versementMin', ['motos' => getMotos()]);
});
Flight::route('POST /versementMin',  [MotoController::class, 'ajouter']);


Flight::route('GET /versementJour', function() {
    Flight::render('moto/versementJour', ['motos' => getMotos() , 'versementJour'=>"..."]);
});
Flight::route('POST /versementJour',  [MotoController::class, 'voirVersement']);


Flight::route('GET /pourcentage', function() {
    Flight::render('salaire/pourcentage');
});
Flight::route('POST /pourcentage', [MotoController::class, 'updatePourcentage'] );

Flight::route('GET /salaireJournalier' ,function() {
    Flight::render('salaire/salaireJournalier');
});
Flight::set('flight.debug',true);