<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html?error=' . urlencode('Debes iniciar sesión'));
    exit();
}
require_once 'conexion.php';

$citas = [];
$error = '';

$stmt = $conn->prepare('SELECT id, codigo, nombre, descripcion FROM citas ORDER BY id DESC');
if ($stmt) {
  $stmt->execute();
  $res = $stmt->get_result();
  if ($res) { $citas = $res->fetch_all(MYSQLI_ASSOC); }
  $stmt->close();
} else {
  $error = 'Error interno';
}

if (isset($conn) && $conn->ping()) { $conn->close(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Listado de Citas</title>
  <link rel="stylesheet" href="styles.css" />
</head>
<body>
  <div class="container" style="max-width: 900px;">
    <div class="header">
      <h1>Citas</h1>
      <p>Consulta, edita o elimina citas</p>
    </div>

    <div id="notification" class="notification" style="display: none;"></div>

    <div style="display:flex; justify-content:flex-end; gap:10px; margin-bottom: 16px;">
      <a href="crear_cita.php" class="btn" style="width:auto;">Nueva Cita</a>
    </div>

    <?php if ($error !== ''): ?>
      <div class="notification error" style="display:block;"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="table-wrapper">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th style="width: 180px;">Acciones</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($citas)): ?>
            <tr><td colspan="5" style="text-align:center; color:#666;">No hay registros</td></tr>
          <?php else: ?>
            <?php foreach ($citas as $c): ?>
              <tr>
                <td><?php echo (int)$c['id']; ?></td>
                <td><?php echo htmlspecialchars($c['codigo']); ?></td>
                <td><?php echo htmlspecialchars($c['nombre']); ?></td>
                <td><?php echo htmlspecialchars($c['descripcion']); ?></td>
                <td>
                  <a class="btn btn-secondary btn-sm" href="editar_cita.php?id=<?php echo (int)$c['id']; ?>">Editar</a>
                  <form action="eliminar_cita.php" method="POST" style="display:inline;" onsubmit="return confirm('¿Eliminar esta cita?');">
                    <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>" />
                    <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="login-link" style="margin-top:16px; display:flex; gap:10px; justify-content:flex-end;">
      <a href="logout.php" class="btn btn-danger" style="width:auto;">Cerrar Sesión</a>
    </div>
  </div>

  <script>
    window.addEventListener('load', function() {
      const p = new URLSearchParams(window.location.search);
      const n = document.getElementById('notification');
      if (p.has('error')) { n.className = 'notification error'; n.textContent = p.get('error'); n.style.display = 'block'; }
      if (p.has('success')) { n.className = 'notification success'; n.textContent = p.get('success'); n.style.display = 'block'; }
    });
  </script>
</body>
</html>