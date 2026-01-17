<?php
// Incluir la conexión a la base de datos
require 'conexion.php';

// Verificar si el token está en la URL
if (isset($_GET['token'])) {
    $token = trim($_GET['token']);

    if ($token === '') {
        echo "<script>alert('Token inválido.');</script>";
        exit();
    }

    // Verificar el token en la tabla password_resets
    $stmt = $conn->prepare("SELECT email, created_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Obtener los datos del token
        $stmt->bind_result($email, $created_at);
        $stmt->fetch();

        // Verificar si el token ha expirado (1 hora de expiración)
        $created_at = new DateTime($created_at);
        $current_time = new DateTime();
        $elapsed_seconds = $current_time->getTimestamp() - $created_at->getTimestamp();

        if ($elapsed_seconds < 3600) {  // Verificar si la diferencia es menor a 1 hora
            // Si es un POST, procesamos la actualización de la contraseña
            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                if ($_POST['new_password'] === $_POST['confirm_password']) {
                    $new_password = $_POST['new_password'];
                    
                    // Usar MD5 para hashear la contraseña
                    $md5_password = md5($new_password);

                    // Actualizar la contraseña en la base de datos
                    $update_stmt = $conn->prepare("UPDATE usuarios SET password = ?, token_recovery = NULL, token_expiration = NULL WHERE email = ?");
                    $update_stmt->bind_param("ss", $md5_password, $email);
                    $update_stmt->execute();

                    // Eliminar el token de la base de datos
                    $delete_stmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                    $delete_stmt->bind_param("s", $token);
                    $delete_stmt->execute();

                    // Mostrar mensaje y redirigir al login
                    echo "<script>
                            alert('Contraseña actualizada exitosamente. Ahora serás redirigido al login.');
                            window.location.href = 'index.php';
                          </script>";
                    exit();
                } else {
                    echo "<script>alert('Las contraseñas no coinciden. Por favor, intenta nuevamente.');</script>";
                }
            }
            // Mostrar el formulario de actualización de contraseña
            include 'restablecer_contenido.php';
        } else {
            echo "<script>alert('El token ha expirado.');</script>";
        }
    } else {
        echo "<script>alert('Token inválido.');</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('No se ha proporcionado un token.');</script>";
}

$conn->close();
?>
