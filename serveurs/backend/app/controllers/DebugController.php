<?php
namespace app\controllers;

use Flight;
use PDO;

class DebugController {

    public static function whoami() {
        $info = [];

        // Qui est le serveur/php (nom d'hôte)
        $hostname = gethostname();                // généralement le container id en Docker
        $info['hostname'] = $hostname;

        // Container id (tentative) : lire cgroup (utile sous Docker)
        $cgroup = @file_get_contents('/proc/self/cgroup');
        if ($cgroup !== false) {
            // trouver un id docker s'il existe
            if (preg_match('/[0-9a-f]{64}/', $cgroup, $m)) {
                $info['container_id'] = $m[0];
            }
        }

        // IP du serveur (IP interne du conteneur)
        // gethostbyname(gethostname()) retourne souvent l'IP interne
        $info['server_ip'] = gethostbyname($hostname);

        // IP du client (prise en compte d'un proxy inverse)
        $clientIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? null;
        // si X-Forwarded-For multiple, prendre la première
        if ($clientIp && strpos($clientIp, ',') !== false) {
            $clientIp = trim(explode(',', $clientIp)[0]);
        }
        $info['client_ip'] = $clientIp;

        // Info base de données (exemple PDO MySQL) : nom de la base en cours
        try {
            // suppose que tu as déjà une fonction/DSN dans config/database.php
            // ici on recrée une connexion PDO rapide pour l'exemple :
            $dsn = 'mysql:host=DB_HOST;port=3306;dbname=information_schema;charset=utf8mb4';
            // remplace DB_HOST, user, pass par tes constantes ou config
            $pdo = new PDO('mysql:host=localhost;port=3306;dbname=cluster_db;charset=utf8mb4','root','',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

            // Nom de la base utilisée par la connexion
            $stmt = $pdo->query('SELECT DATABASE() as dbname');
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $info['db_name'] = $row['dbname'] ?? null;

            // Version
            $info['db_version'] = $pdo->query('SELECT VERSION()')->fetchColumn();
        } catch (\Throwable $e) {
            $info['db_error'] = $e->getMessage();
        }

        Flight::json($info);
    }
}
