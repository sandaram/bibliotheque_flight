<?php

namespace App\Controllers;

use Flight;
use App\Models\Formation;

class FormationsController
{
    // GET /api/formations
    public static function index()
    {
        $formations = Formation::getAll();
        Flight::json($formations, 200);
    }

    // GET /api/formations/@id
    public static function show($id)
    {
        $formation = Formation::getById((int) $id);

        if (!$formation) {
            Flight::json(['message' => "Formation $id introuvable"], 404);
            return;
        }

        Flight::json($formation, 200);
    }

    // POST /api/formations
    public static function create()
    {
        $data = Flight::request()->data->getData();

        // Si les données sont envoyées au format JSON
        if (empty($data)) {
            $data = json_decode(Flight::request()->getBody(), true) ?? [];
        }

        if (empty($data['titre']) || empty($data['description']) || empty($data['niveau'])) {
            Flight::json(['message' => 'Tous les champs sont requis'], 400);
            return;
        }

        $id = Formation::create($data);
        $nouvelleFormation = array_merge(['id' => $id], $data);

        Flight::json($nouvelleFormation, 201);
    }
}