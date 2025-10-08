<?php
    session_start();
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.html?error=' . urlencode('Debes iniciar sesión'));
        exit();
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crear Cita</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container" style="max-width: 520px;">
    <div class="header">
      <h1>Nueva Cita</h1>
      <p>Registra una nueva cita</p>
    </div>

    <div id="notification" class="notification"></div>

    <form id="citaForm" action="guardar_cita.php" method="POST">
      <div class="form-group">
        <label for="codigo">Código</label>
        <input type="text" id="codigo" name="codigo" maxlength="50" placeholder="Ej: CT-001" required>
      </div>
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="50" placeholder="Nombre de la cita" required>
      </div>
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" id="descripcion" name="descripcion" maxlength="100" placeholder="Descripción breve" required>
      </div>

      <button type="submit" class="btn">Guardar Cita</button>
    </form>

    <div class="login-link" style="margin-top: 16px; display:flex; gap:10px;">
      <a href="citas.php" class="btn" style="width:auto;">Ver listado</a>
    </div>
  </div>

  <script>
    document.getElementById('citaForm').addEventListener('submit', function(e) {
      const codigo = document.getElementById('codigo').value.trim();
      const nombre = document.getElementById('nombre').value.trim();
      const descripcion = document.getElementById('descripcion').value.trim();
      if (!codigo || !nombre || !descripcion) {
        e.preventDefault();
        alert('Completa todos los campos');
        return false;
      }
    });

    window.addEventListener('load', function() {
      const p = new URLSearchParams(window.location.search);
      const n = document.getElementById('notification');
      if (p.has('error')) { n.className = 'notification error'; n.textContent = p.get('error'); n.style.display = 'block'; }
      if (p.has('success')) { n.className = 'notification success'; n.textContent = p.get('success'); n.style.display = 'block'; }
    });
  </script>
</body>
</html>