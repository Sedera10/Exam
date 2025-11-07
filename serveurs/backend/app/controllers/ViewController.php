<?php
namespace app\controllers;

use Flight;

class ViewController {
    public static function home() {
        Flight::render('home.php', ['title' => 'Accueil']);
    }

    public static function bases() {
        Flight::render('bases.php', ['title' => 'Datasource']);
    }

    public static function servers() {
        Flight::render('servers.php', ['title' => 'Serveurs']);
    }
}
