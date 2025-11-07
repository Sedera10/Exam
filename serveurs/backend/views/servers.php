<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des Serveurs</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" 
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous">

  <style>
    body {
      background-color: #fdfcfcff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .container {
      max-width: 1100px;
      margin: 40px auto;
      margin-top : 50px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(230, 227, 227, 0.05);
      padding: 40px;
    }

    h1 {
      font-weight: 600;
      color: #333;
    }

    .form-section {
      background: #f9fafc;
      border: 1px solid #e1e5eb;
      border-radius: 8px;
      padding: 25px;
      margin-bottom: 40px;
    }

    .form-section h2 {
      font-size: 1.3rem;
      margin-bottom: 20px;
    }

    table thead {
      background-color: #212529;
      color: white;
    }

    table tbody tr:hover {
      background-color: #f1f3f6;
    }

    .btn-action {
      display: flex;
      gap: 8px;
    }

    .btn-danger, .btn-warning {
      padding: 4px 10px;
      font-size: 0.9rem;
    }

    footer {
      text-align: center;
      margin-top: 40px;
      color: #666;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1 class="text-center mb-4">Gestion des Serveurs</h1>

    <div class="form-section">
      <h2>Ajouter un serveur</h2>
      <form class="d-flex align-items-end gap-3 flex-wrap">
        <div class="flex-grow-1">
          <label class="form-label">Choisir un type de serveur</label>
          <select class="form-select" required>
            <option selected disabled>-- Sélectionner --</option>
            <option value="1">Serveur Web</option>
            <option value="2">Base de Données</option>
            <option value="3">Cache</option>
          </select>
        </div>

        <button type="submit" class="btn btn-primary">Créer</button>
      </form>
    </div>

    <div class="content">
      <h2 class="mb-3">Liste des serveurs en cours</h2>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Conteneur</th>
              <th>ID du conteneur</th>
              <th>Port</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="servers-table">
            <!-- Lignes dynamiques -->
          </tbody>
        </table>
      </div>
    </div>

    <footer>
      &copy; <?= date('Y') ?> — Gestion des serveurs Docker
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
          integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+ujF4GxCgCk5JYh1YfP4YLX5P7haT" 
          crossorigin="anonymous"></script>

<script>
  async function loadServers() {
    const res = await fetch('http://localhost:89/servers');
    const data = await res.json();

    const tbody = document.getElementById('servers-table');
    tbody.innerHTML = '';

    data.forEach(server => {
      const isRunning = server.status === 'running';
      const row = `
        <tr>
          <td>${server.name}</td>
          <td>${server.container_name}</td>
          <td>${server.container_id}</td>
          <td>${server.port}</td>
          <td>
            <span class="badge ${isRunning ? 'bg-success' : 'bg-danger'}">
              ${isRunning ? 'Running' : 'Stopped'}
            </span>
          </td>
          <td class="btn-action">
            <button class="btn ${isRunning ? 'btn-warning' : 'btn-success'} btn-sm"
              onclick="toggleServerStatus(${server.id}, '${isRunning ? 'stopped' : 'running'}')">
              ${isRunning ? 'Stop' : 'Start'}
            </button>
            <button class="btn btn-danger btn-sm" onclick="deleteServer(${server.id})">Delete</button>
          </td>
        </tr>`;
      tbody.insertAdjacentHTML('beforeend', row);
    });
  }

  async function toggleServerStatus(id, status) {
    await fetch(`http://localhost:89/servers/${id}`, {
      method: 'PUT',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({status})
    });
    loadServers();
  }

  async function deleteServer(id) {
    if (confirm("Supprimer ce serveur ?")) {
      await fetch(`http://localhost:89/servers/${id}`, {method: 'DELETE'});
      loadServers();
    }
  }

  loadServers();
</script>
</body>
</html>
