<?php
namespace app\controllers;

use app\models\Base;
use Flight;

class BaseController {

    public static function getAll() {
        $model = new Base(Flight::db());
        Flight::json($model->getAll());
    }

    public static function getById($id) {
        $model = new Base(Flight::db());
        $data = $model->getById($id);
        if ($data)
            Flight::json($data);
        else
            Flight::json(['error' => 'Base non trouvée'], 404);
    }

    public static function create() {
        $data = Flight::request()->data->getData();
        $model = new Base(Flight::db());
        $model->add($data);
        Flight::json(['message' => 'Base ajoutée avec succès'], 201);
    }

    public static function updateStatus($id) {
        $data = Flight::request()->data->getData();
        $status = $data['status'] ?? 'stopped';

        $model = new Base(Flight::db());
        $base = $model->getById($id);
        if (!$base) {
            Flight::json(['error' => 'Base introuvable'], 404);
            return;
        }

        $containerId = escapeshellarg($base['container_name']);

        if ($status === 'running') {
            exec("docker start $containerId 2>&1", $output, $returnVar);
            Flight::json([
                'output' => $output,
                'return' => $returnVar
            ]);
        } else {
            exec("docker stop $containerId", $output, $returnVar);
            Flight::json([
                'output' => $output,
                'return' => $returnVar
            ]);
        }

        $model->updateStatus($id, $status);
        Flight::json(['message' => "Conteneur #$containerId mis à jour et statut en $status"]);
    }


    public static function delete($id) {
        $model = new Base(Flight::db());
        $model->delete($id);
        Flight::json(['message' => "Base #$id supprimée"]);
    }
}
