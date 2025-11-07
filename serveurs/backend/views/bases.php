<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des Bases de Données</title>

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
      margin-top: 50px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(219, 210, 210, 0.05);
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
    <h1 class="text-center mb-4">Gestion des Bases de Données</h1>

    <div class="form-section">
      <h2>Créer une nouvelle base</h2>
      <form class="row g-3 align-items-end">
        <div class="col-md-5">
          <label for="dbname" class="form-label">Nom de la base</label>
          <input type="text" class="form-control" id="dbname" placeholder="ex: clients_db" required>
        </div>

        <div class="col-md-4">
          <label for="dbtype" class="form-label">Type</label>
          <select id="dbtype" class="form-select" required>
            <option selected disabled>-- Choisir un type --</option>
            <option value="mysql">MySQL</option>
            <option value="postgresql">PostgreSQL</option>
            <option value="mongo">MongoDB</option>
          </select>
        </div>

        <div class="col-md-3 d-grid">
          <button type="submit" class="btn btn-primary">Créer</button>
        </div>
      </form>
    </div>

    <div class="content">
      <h2 class="mb-3">Bases existantes</h2>
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead>
            <tr>
              <th>Nom</th>
              <th>Conteneur</th>
              <th>Hôte</th>
              <th>Port</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="bases-table">
            <!-- Les lignes seront insérées dynamiquement -->
          </tbody>
        </table>
      </div>
    </div>


    <footer>
      &copy; <?= date('Y') ?> — Gestion des bases de données Docker
    </footer>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" 
          integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+ujF4GxCgCk5JYh1YfP4YLX5P7haT" 
          crossorigin="anonymous"></script>

<script>
  async function loadBases() {
    const res = await fetch('http://localhost:89/bases');
    const data = await res.json();

    const tbody = document.getElementById('bases-table');
    tbody.innerHTML = '';

    data.forEach(base => {
      const isRunning = base.status === 'running';
      const row = `
        <tr>
          <td>${base.name}</td>
          <td>${base.container_name}</td>
          <td>${base.host}</td>
          <td>${base.port}</td>
          <td>
            <span class="badge ${isRunning ? 'bg-success' : 'bg-danger'}">
              ${isRunning ? 'Running' : 'Stopped'}
            </span>
          </td>
          <td class="btn-action">
            <button class="btn ${isRunning ? 'btn-warning' : 'btn-success'} btn-sm"
              onclick="toggleBaseStatus(${base.id}, '${isRunning ? 'stopped' : 'running'}')">
              ${isRunning ? 'Stop' : 'Start'}
            </button>
            <button class="btn btn-danger btn-sm" onclick="deleteBase(${base.id})">Delete</button>
          </td>
        </tr>`;
      tbody.insertAdjacentHTML('beforeend', row);
    });
  }

  async function toggleBaseStatus(id, status) {
    await fetch(`http://localhost:89/bases/${id}`, {
      method: 'PUT',
      headers: {'Content-Type': 'application/json'},
      body: JSON.stringify({status})
    });
    loadBases();
  }

  async function deleteBase(id) {
    if (confirm("Supprimer cette base ?")) {
      await fetch(`http://localhost:89/bases/${id}`, {method: 'DELETE'});
      loadBases();
    }
  }

  loadBases();
</script>
</body>
</html>
