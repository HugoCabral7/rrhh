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

// Obtener el ID del usuario a cambiar
$id_user = (int)$_GET['id'];

// Consultar el estado actual del usuario
$query = "SELECT status FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($status);
$stmt->fetch();
$stmt->close();

if ($status === null) {
    header("Location: administrar_usuarios.php?error=usuario_no_encontrado");
    exit();
}

// Cambiar el estado (si está activo, lo pondremos anulado, y viceversa)
$new_status = ($status == 'activo') ? 'anulado' : 'activo';

$query = "UPDATE usuarios SET status = ? WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("si", $new_status, $id_user);
$stmt->execute();
$stmt->close();

// Redirigir a la página de administración de usuarios con un mensaje de éxito
$_SESSION['success'] = $new_status == 'activo' ? "Usuario activado correctamente." : "Usuario anulado correctamente.";
header("Location: administrar_usuarios.php");
exit();
?>
