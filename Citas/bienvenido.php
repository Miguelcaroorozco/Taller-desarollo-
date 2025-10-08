<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.html?error=' . urlencode('Debes iniciar sesión'));
    exit();
}
header('Location: crear_cita.php');
exit();
?>
