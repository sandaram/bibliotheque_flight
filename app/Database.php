<?php

// Création du dossier writable s'il n'existe pas
$dbDir = __DIR__ . '/../writable';
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0777, true);
}

$dbFile = $dbDir . '/data.sqlite';

// Enregistrement du service DB dans Flight PHP
Flight::register('db', PDO::class, [
    'sqlite:' . $dbFile,
    null,
    null,
    [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
]);