<?php

namespace App\Models;

use Flight;

class Formation
{
    /**
     * Récupère la liste des formations triées
     */
    public static function getAll(): array
    {
        $db = Flight::db();
        $stmt = $db->query("SELECT * FROM formations ORDER BY niveau ASC, titre ASC");
        return $stmt->fetchAll();
    }

    /**
     * Récupère une formation par son ID
     */
    public static function getById(int $id): ?array
    {
        $db = Flight::db();
        $stmt = $db->prepare("SELECT * FROM formations WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Ajoute une nouvelle formation
     */
    public static function create(array $data): int
    {
        $db = Flight::db();
        $stmt = $db->prepare("INSERT INTO formations (titre, description, niveau) VALUES (?, ?, ?)");
        $stmt->execute([
            trim($data['titre']),
            trim($data['description']),
            trim($data['niveau'])
        ]);
        return (int) $db->lastInsertId();
    }
}