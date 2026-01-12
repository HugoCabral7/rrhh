<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado un ID de usuario
if (!isset($_GET['id'])) {
    header("Location: administrar_usuarios.php?error=usuario_no_encontrado");
    exit();
}

// Obtener el ID del usuario a eliminar
$id_user = (int)$_GET['id'];

// Consultar si el usuario existe
$query = "SELECT id_user FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    header("Location: administrar_usuarios.php?error=usuario_no_encontrado");
    exit();
}

// Eliminar el usuario de la base de datos
$query = "DELETE FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->close();

// Redirigir a la página de administración de usuarios con un mensaje de éxito
$_SESSION['success'] = "Usuario eliminado correctamente.";
header("Location: administrar_usuarios.php");
exit();
?>
