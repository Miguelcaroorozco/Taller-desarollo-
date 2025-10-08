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
    redirect_with('citas.php', 'error', 'Método no permitido');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    redirect_with('citas.php', 'error', 'ID inválido');
}

$stmt = $conn->prepare('DELETE FROM citas WHERE id = ?');
if (!$stmt) { redirect_with('citas.php', 'error', 'Error interno'); }
$stmt->bind_param('i', $id);
$ok = $stmt->execute();
$stmt->close();
if (isset($conn) && $conn->ping()) { $conn->close(); }

if (!$ok) { redirect_with('citas.php', 'error', 'No se pudo eliminar'); }
redirect_with('citas.php', 'success', 'Cita eliminada');
