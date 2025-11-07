<?php
$host = "mysql-haproxy";  // ton load balancer MySQL
$user = "root";
$pass = "";
$db   = "cluster_db";     // ou n’importe quelle base
$port = 3310;

try {
    $conn = new mysqli($host, $user, $pass, $db, $port);

    if ($conn->connect_error) {
        throw new Exception("Erreur de connexion MySQL : " . $conn->connect_error);
    }

    // Récupère le nom du serveur MySQL actif
    $result = $conn->query("SELECT @@hostname AS serveur_actif, @@server_id as server_id");
    $row = $result->fetch_assoc();
    $mysql_server = $row['serveur_actif'];
    $serverId = $row['server_id'];

    // Nom du serveur web (Apache)
    $web_server = gethostname();

    echo "<h2>Informations du serveur</h2>";
    echo "<p><b>Serveur Web (Apache)</b> : $web_server</p>";
    echo "<p><b>Serveur MySQL actif</b> : $mysql_server</p>";

    $conn->close();

} catch (Exception $e) {
    echo "<pre>Erreur : " . $e->getMessage() . "</pre>";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Examen Clustering</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" 
        rel="stylesheet" 
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" 
        crossorigin="anonymous">

  <style>
    body {
      background-color: #f8f9fa;
    }
    .main-container {
      max-width: 900px;
      margin-top: 60px;
      background: #fff;
      padding: 40px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .section-box {
      border: 1px solid #dee2e6;
      border-radius: 10px;
      padding: 20px;
      background-color: #fdfdfd;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    .section-box a {
      text-decoration: none;
      color: #0d6efd;
      font-weight: 500;
    }
    .section-box a:hover {
      text-decoration: underline;
    }
    .form-test {
      margin-top: 50px;
      padding: 25px;
      background-color: #f1f3f5;
      border-radius: 10px;
    }
  </style>
</head>
<body>
  <div class="container main-container">
    <h1 class="text-center mb-4">Examen Clustering</h1>
    <p class="text-center text-muted mb-5">
      Les détails du serveur qui répond et de la base utilisée.
    </p>

    <div class="row g-4 mb-4">
      <!-- Section Serveur -->
      <div class="col-md-6">
        <div class="section-box text-center">
          <h5 class="mb-3">Serveur Actif</h5>
          <p><strong>Nom :</strong> <?= $web_server ?> </p>
          <p><strong>IP :</strong> </p>
          <p><strong>Status :</strong> 🟢 En ligne</p>
          <a href="/servers-page" class="btn btn-outline-primary mt-2">Configurer Serveurs</a>
        </div>
      </div>

      <!-- Section Base -->
      <div class="col-md-6">
        <div class="section-box text-center">
          <h5 class="mb-3">Base Utilisée</h5>
          <p><strong>Nom :</strong> <?= $mysql_server ?></p>
          <p><strong>Type :</strong> MySQL (Server Id : <?=$serverId?>)</p>
          <p><strong>Status :</strong> 🟢 Connectée</p>
          <a href="/bases-page" class="btn btn-outline-primary mt-2">Configurer Bases</a>
        </div>
      </div>
    </div>

    <!-- Formulaire de test de session -->
    <div class="form-test">
      <h5 class="mb-3 text-center">Tester la session</h5>
      <form class="d-flex justify-content-center">
        <div class="me-3">
          <label for="film" class="form-label">Quel est votre film préféré ?</label>
          <input type="text" id="film" name="film" class="form-control" placeholder="Entrez votre réponse...">
        </div>
        <div class="align-self-end">
          <button type="submit" class="btn btn-success mb-1">Tester</button>
        </div>
      </form>
    </div>

  </div>

  <!-- à placer juste avant </body> -->
<script>
  async function loadWhoami() {
    try {
      const res = await fetch('/whoami');
      if (!res.ok) throw new Error('Erreur whoami: ' + res.status);
      const info = await res.json();

      // Remplir la section Serveur
      document.getElementById('srv-name').textContent = info.hostname || 'N/A';
      document.getElementById('srv-ip').textContent = info.server_ip || 'N/A';
      document.getElementById('srv-status').textContent = info.server_ip ? '🟢 En ligne' : '⚠️ Inconnu';

      // Remplir la section Base
      document.getElementById('db-name').textContent = info.db_name || 'N/A';
      document.getElementById('db-type').textContent = 'MySQL'; // ou déduire depuis DSN
      document.getElementById('db-status').textContent = info.db_name ? '🟢 Connectée' : '⚠️ Non connectée';

      // Optionnel, afficher container id et client IP pour debug
      const more = document.getElementById('more-info');
      if (more) {
        more.innerHTML = `<small>container: ${info.container_id || 'N/A'} · client IP: ${info.client_ip || 'N/A'}</small>`;
      }

    } catch (err) {
      console.error(err);
    }
  }

  // au chargement
  //window.addEventListener('DOMContentLoaded', loadWhoami);
</script>

</body>
</html>
