<?php
namespace app\controllers;

use app\models\Server;
use Flight;

class ServerController {

    public static function getAll() {
        $model = new Server(Flight::db());
        Flight::json($model->getAll());
    }

    public static function updateStatus($id) {
        $data = Flight::request()->data->getData();
        $status = $data['status'] ?? 'stopped';

        $model = new Server(Flight::db());
        $web = $model->getById($id);
        if (!$web) {
            Flight::json(['error' => 'Serveur Web introuvable'], 404);
            return;
        }

        $containerId = escapeshellarg($web['container_name']); // ou container_id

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
}
