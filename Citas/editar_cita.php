<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html?error=' . urlencode('Debes iniciar sesión'));
    exit();
}
require_once 'conexion.php';

function redirect_with($page, $type, $message) {
    header("Location: {$page}?{$type}=" . urlencode($message));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $codigo = trim($_POST['codigo'] ?? '');
    $nombre = trim($_POST['nombre'] ?? '');
    $descripcion = trim($_POST['descripcion'] ?? '');
    if ($id <= 0 || $codigo === '' || $nombre === '' || $descripcion === '') {
        redirect_with('citas.php', 'error', 'Datos inválidos');
    }
    if (strlen($codigo) > 50 || strlen($nombre) > 50 || strlen($descripcion) > 100) {
        redirect_with('citas.php', 'error', 'Longitud de campos excedida');
    }

    $stmt = $conn->prepare('UPDATE citas SET codigo = ?, nombre = ?, descripcion = ? WHERE id = ?');
    if (!$stmt) { redirect_with('citas.php', 'error', 'Error interno'); }
    $stmt->bind_param('sssi', $codigo, $nombre, $descripcion, $id);
    $ok = $stmt->execute();
    $stmt->close();
    if (isset($conn) && $conn->ping()) { $conn->close(); }
    if (!$ok) { redirect_with('citas.php', 'error', 'No se pudo actualizar'); }
    redirect_with('citas.php', 'success', 'Cita actualizada');
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { redirect_with('citas.php', 'error', 'ID inválido'); }

$stmt = $conn->prepare('SELECT id, codigo, nombre, descripcion FROM citas WHERE id = ?');
if (!$stmt) { redirect_with('citas.php', 'error', 'Error interno'); }
$stmt->bind_param('i', $id);
$stmt->execute();
$res = $stmt->get_result();
$cita = $res ? $res->fetch_assoc() : null;
$stmt->close();
if (!$cita) {
    if (isset($conn) && $conn->ping()) { $conn->close(); }
    redirect_with('citas.php', 'error', 'Cita no encontrada');
}
if (isset($conn) && $conn->ping()) { $conn->close(); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Cita</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container" style="max-width: 520px;">
    <div class="header">
      <h1>Editar Cita</h1>
      <p>Actualiza los datos de la cita</p>
    </div>

    <form method="POST" action="editar_cita.php">
      <input type="hidden" name="id" value="<?php echo (int)$cita['id']; ?>" />
      <div class="form-group">
        <label for="codigo">Código</label>
        <input type="text" id="codigo" name="codigo" maxlength="50" value="<?php echo htmlspecialchars($cita['codigo']); ?>" required>
      </div>
      <div class="form-group">
        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" maxlength="50" value="<?php echo htmlspecialchars($cita['nombre']); ?>" required>
      </div>
      <div class="form-group">
        <label for="descripcion">Descripción</label>
        <input type="text" id="descripcion" name="descripcion" maxlength="100" value="<?php echo htmlspecialchars($cita['descripcion']); ?>" required>
      </div>
      <button type="submit" class="btn">Guardar Cambios</button>
    </form>

    <div class="login-link" style="margin-top: 16px; display:flex; gap:10px;">
      <a class="btn" style="width:auto;" href="citas.php">Volver al listado</a>
    </div>
  </div>
</body>
</html>