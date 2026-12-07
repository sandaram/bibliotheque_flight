<?php

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/Database.php';

$db = Flight::db();

echo "=== 1. Execution de la Migration ===\n";

// Suppression et re-création de la table 'formations'
$db->exec("DROP TABLE IF EXISTS formations");

$db->exec("
    CREATE TABLE formations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        titre VARCHAR(255) NOT NULL,
        description TEXT NOT NULL,
        niveau VARCHAR(10) NOT NULL
    )
");

echo "Table 'formations' créée avec succès.\n\n";

echo "=== 2. Insertion du Seeder ===\n";

// Vos 6 formations d'origine
$formations = [
    ['titre' => 'Algorithmique',        'description' => 'Structures de contrôle, tableaux, complexité.',        'niveau' => 'L1'],
    ['titre' => 'Bases de données',     'description' => 'Modèle relationnel, SQL, normalisation.',              'niveau' => 'L1'],
    ['titre' => 'Développement web',    'description' => 'HTML, CSS, PHP et échanges client-serveur.',           'niveau' => 'L2'],
    ['titre' => 'Réseaux',              'description' => 'Modèle TCP/IP, adressage, services réseau.',           'niveau' => 'L2'],
    ['titre' => 'Développement mobile', 'description' => 'Applications Android, consommation d\'API.',           'niveau' => 'L3'],
    ['titre' => 'Architecture logicielle', 'description' => 'Couches, API REST, séparation front / back.',      'niveau' => 'L3'],
];

$stmt = $db->prepare("INSERT INTO formations (titre, description, niveau) VALUES (:titre, :description, :niveau)");

foreach ($formations as $formation) {
    $stmt->execute([
        ':titre'       => $formation['titre'],
        ':description' => $formation['description'],
        ':niveau'      => $formation['niveau']
    ]);
}

echo "Seeder exécuté : 6 formations insérées !\n";