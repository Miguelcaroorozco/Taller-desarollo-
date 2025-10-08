<?php
require_once 'conexion.php';

// Función para redirigir con mensaje
function redirect($page, $type, $message) {
    header("Location: $page?$type=" . urlencode($message));
    exit();
}

// Verificar que se enviaron los datos por POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('registro.html', 'error', 'Método no permitido');
}

// Obtener y limpiar los datos del formulario
$nombre = trim($_POST['nombres'] ?? '');
$correo = trim($_POST['correo'] ?? '');
$contrasena = $_POST['contrasena'] ?? '';
$confirmar_contrasena = $_POST['confirmar_contrasena'] ?? '';

// Validaciones del servidor
$errores = [];

// Validar nombre
if (empty($nombre)) {
    $errores[] = "El nombre es obligatorio";
} elseif (strlen($nombre) < 2) {
    $errores[] = "El nombre debe tener al menos 2 caracteres";
} elseif (!preg_match("/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/", $nombre)) {
    $errores[] = "El nombre solo puede contener letras y espacios";
}

// Validar correo
if (empty($correo)) {
    $errores[] = "El correo electrónico es obligatorio";
} elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $errores[] = "El formato del correo electrónico no es válido";
}

// Validar contraseña
if (empty($contrasena)) {
    $errores[] = "La contraseña es obligatoria";
} elseif (strlen($contrasena) < 6) {
    $errores[] = "La contraseña debe tener al menos 6 caracteres";
}

// Validar confirmación de contraseña
if ($contrasena !== $confirmar_contrasena) {
    $errores[] = "Las contraseñas no coinciden";
}

// Si hay errores, redirigir de vuelta al formulario
if (!empty($errores)) {
    $mensaje_error = implode(". ", $errores);
    redirect('registro.html', 'error', $mensaje_error);
}

try {
    // Verificar si el correo ya existe en la base de datos
    $sql_verificar = "SELECT id FROM usuarios WHERE correo = ?";
    $stmt_verificar = $conn->prepare($sql_verificar);
    
    if ($stmt_verificar === false) {
        throw new Exception("Error en la preparación de la consulta: " . $conn->error);
    }
    
    $stmt_verificar->bind_param("s", $correo);
    $stmt_verificar->execute();
    $resultado = $stmt_verificar->get_result();
    
    // Si ya existe un usuario con ese correo
    if ($resultado->num_rows > 0) {
        $stmt_verificar->close();
        redirect('registro.html', 'error', 'Ya existe una cuenta registrada con este correo electrónico');
    }
    
    $stmt_verificar->close();
    
    // Insertar el nuevo usuario
    $sql_insertar = "INSERT INTO usuarios (nombres, correo, contrasena) VALUES (?, ?, ?)";
    $stmt_insertar = $conn->prepare($sql_insertar);
    
    if ($stmt_insertar === false) {
        throw new Exception("Error en la preparación de la consulta de inserción: " . $conn->error);
    }
    
    $stmt_insertar->bind_param("sss", $nombre, $correo, $contrasena);
    
    if ($stmt_insertar->execute()) {
        $stmt_insertar->close();
        $conn->close();
        
    // Registro exitoso
    redirect('login.html', 'success', 'Cuenta creada exitosamente. Ahora puedes iniciar sesión');
    } else {
        throw new Exception("Error al crear la cuenta: " . $stmt_insertar->error);
    }
    
} catch (Exception $e) {
    // Manejo de errores de base de datos
    error_log("Error en registro.php: " . $e->getMessage());
    redirect('registro.html', 'error', 'Ocurrió un error interno. Por favor, inténtalo más tarde');
} finally {
    // Cerrar la conexión si aún está abierta
    if (isset($conn) && $conn->ping()) {
        $conn->close();
    }
}
?>