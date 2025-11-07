<?php
Flight::register('db', 'PDO', [
    'mysql:host=mysql-haproxy;port=3310;dbname=cluster_db;charset=utf8;ssl=false',
    'root',   // utilisateur MySQL
    ''        // mot de passe MySQL
], function ($db) {
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});
