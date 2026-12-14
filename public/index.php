<?php

require_once __DIR__ . '/../vendor/autoload.php';

// Afficher le détail des erreurs (à désactiver en production)
Flight::set('flight.debug', true);

// Chemin des vues
Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Chargement des routes
require_once __DIR__ . '/../app/config/route.php';

// Démarrage de Flight
Flight::start();