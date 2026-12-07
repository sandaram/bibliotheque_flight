<?php

require __DIR__ . '/../vendor/autoload.php';
use App\Controllers\FormationsController;
Flight::path(__DIR__ . '/../app');
Flight::set('flight.log_errors', true);
// Enregistrement de la connexion PDO SQLite dans Flight
Flight::register('db', PDO::class, [
    'sqlite:' . __DIR__ . '/../writable/data.sqlite',
    null,
    null,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
]);
Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::route('/', function () {
    Flight::render('index'); // Fichier app/views/index.php
});

// Groupement des endpoints API REST
Flight::route('GET /api/formations', [FormationsController::class, 'index']);
Flight::route('GET /api/formations/@id', [FormationsController::class, 'show']);
Flight::route('POST /api/formations', [FormationsController::class, 'create']);

// Chargement des routes
//require __DIR__ . '/../app/routes.php'; // ou définissez les routes ici

// En-têtes CORS pour autoriser les requêtes du frontend
Flight::before('start', function() {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
});

Flight::start();