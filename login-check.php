<?php
session_start();
require 'conexion.php'; // Conexión a la base de datos

// Verificar si el usuario está logueado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validación de campos vacíos
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Por favor, complete todos los campos.";
        header("Location: index.php?error=campos_vacios");
        exit();
    }

    // Consulta a la base de datos para verificar usuario
    $query = $conn->prepare("SELECT id_user, username, name_user, password, permisos_acceso, status FROM usuarios WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // Verificar contraseña con MD5
        if (md5($password) === $user['password']) {
            if ($user['status'] === 'activo') {
                // Guardar información en la sesión
                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['name_user'] = $user['name_user']; // Guardar el nombre del usuario
                $_SESSION['permisos_acceso'] = $user['permisos_acceso'];

                // Redirigir según el rol
                switch ($user['permisos_acceso']) {
                    case 'super_admin':
                        header("Location: start.php"); // Redirigir al inicio de super admin
                        exit();
                    case 'moderador':
                        header("Location: start.php"); // Redirigir al inicio de moderador
                        exit();
                    default:
                        header("Location: index.php?error=rol_no_valido");
                        exit();
                }
            } else {
                header("Location: index.php?error=usuario_desactivado");
                exit();
            }
        } else {
            header("Location: index.php?error=contraseña_incorrecta");
            exit();
        }
    } else {
        header("Location: index.php?error=usuario_no_existente");
        exit();
    }
    
    $conn->close(); // Cerrar la conexión después de la consulta
}
