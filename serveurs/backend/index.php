<?php

require_once 'flight/Flight.php';
require __DIR__ . '/config/database.php';
// require __DIR__ . '/vendor/autoload.php'; // pour les namespaces App\*

Flight::path(__DIR__ . '/app/controllers');
Flight::set('flight.views.path', __DIR__ . '/views');

use app\controllers\UserController;
use app\controllers\BaseController;
use app\controllers\ServerController;
use app\controllers\ViewController;
use app\controllers\DebugController;

// --- ROUTES UTILISATEURS ---
Flight::route('GET /users', [UserController::class, 'getAll']);
Flight::route('GET /users/@id', [UserController::class, 'getById']);
Flight::route('POST /users', [UserController::class, 'create']);
Flight::route('PUT /users/@id', [UserController::class, 'update']);
Flight::route('DELETE /users/@id', [UserController::class, 'delete']);


// --- ROUTES BASES DE DONNÉES ---
Flight::route('GET /bases', [BaseController::class, 'getAll']);
Flight::route('GET /bases/@id', [BaseController::class, 'getById']);
Flight::route('POST /bases', [BaseController::class, 'create']);
Flight::route('PUT /bases/@id', [BaseController::class, 'updateStatus']);
Flight::route('DELETE /bases/@id', [BaseController::class, 'delete']);

// --- ROUTES SERVEURS WEB
Flight::route('GET /servers', [ServerController::class, 'getAll']);
Flight::route('GET /servers/@id', [ServerController::class, 'getById']);
Flight::route('POST /servers', [ServerController::class, 'create']);
Flight::route('PUT /servers/@id', [ServerController::class, 'updateStatus']);
Flight::route('DELETE /servers/@id', [ServerController::class, 'delete']);

// Routes pour les pages web
Flight::route('GET /', [ViewController::class, 'home']);
Flight::route('GET /bases-page', [ViewController::class, 'bases']);
Flight::route('GET /servers-page', [ViewController::class, 'servers']);


Flight::route('GET /whoami', [DebugController::class, 'whoami']);

// --- LANCEMENT DE FLIGHT ---
Flight::before('start', function(&$params, &$output){
    header('Access-Control-Allow-Origin: *'); // ou votre domaine spécifique
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
});
Flight::start();
