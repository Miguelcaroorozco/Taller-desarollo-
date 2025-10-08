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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect_with('crear_cita.php', 'error', 'Método no permitido');
}

$codigo = trim($_POST['codigo'] ?? '');
$nombre = trim($_POST['nombre'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');

if ($codigo === '' || $nombre === '' || $descripcion === '') {
    redirect_with('crear_cita.php', 'error', 'Todos los campos son obligatorios');
}
if (strlen($codigo) > 50 || strlen($nombre) > 50 || strlen($descripcion) > 100) {
    redirect_with('crear_cita.php', 'error', 'Longitud de campos excedida');
}

$check = $conn->prepare('SELECT id FROM citas WHERE codigo = ? LIMIT 1');
if (!$check) {
    redirect_with('crear_cita.php', 'error', 'Error interno');
}
$check->bind_param('s', $codigo);
$check->execute();
$res = $check->get_result();
if ($res && $res->num_rows > 0) {
    $check->close();
    redirect_with('crear_cita.php', 'error', 'Ya existe una cita con ese código');
}
$check->close();

$stmt = $conn->prepare('INSERT INTO citas (codigo, nombre, descripcion) VALUES (?, ?, ?)');
if (!$stmt) {
    redirect_with('crear_cita.php', 'error', 'Error interno');
}
$stmt->bind_param('sss', $codigo, $nombre, $descripcion);
$ok = $stmt->execute();
$stmt->close();

if (!$ok) {
    redirect_with('crear_cita.php', 'error', 'Ocurrió un error al guardar la cita');
}

if (isset($conn) && $conn->ping()) { $conn->close(); }

redirect_with('crear_cita.php', 'success', 'Cita guardada correctamente');
