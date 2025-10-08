<?php
require_once 'conexion.php';

// Función para redirigir con mensaje
function redirect($page, $type, $message) {
    header("Location: $page?$type=" . urlencode($message));
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.html', 'error', 'Método no permitido');
}

$email = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';

// Validaciones básicas
if ($email === '' || $contrasena === '') {
    redirect('login.html', 'error', 'Por favor completa todos los campos');
}

try {
    // Buscar usuario por correo
    $sql = "SELECT id, nombres, correo, contrasena FROM usuarios WHERE correo = ?"; 
    $stmt = $conn->prepare($sql); 
    
    if ($stmt === false) { 
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    } 
    
    $stmt->bind_param("s", $email); 
    $stmt->execute(); 
    $result = $stmt->get_result(); 
    
    if ($result->num_rows > 0) { 
        $row = $result->fetch_assoc();
        
        // Verificar la contraseña
        if ($contrasena === $row['contrasena']) {
            // Login exitoso
            session_start();
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['nombres'];
            $_SESSION['user_email'] = $row['correo'];
            // Redirige directamente a crear cita
            header('Location: crear_cita.php');
            exit();
        } else {
            // Contraseña incorrecta
            redirect('login.html', 'error', 'Correo o contraseña incorrectos');
        }
    } else { 
        // Usuario no encontrado
        redirect('login.html', 'error', 'Correo o contraseña incorrectos');
    }
    
    $stmt->close();
    
} catch (Exception $e) {
    error_log("Error en login.php: " . $e->getMessage());
    redirect('login.html', 'error', 'Error interno del servidor');
} finally {
    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
}