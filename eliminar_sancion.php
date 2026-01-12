<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario desde la sesión
$id_user = $_SESSION['id_user'];

// Obtener el nombre, foto y permisos de acceso del usuario
$query = "SELECT name_user, foto, permisos_acceso FROM usuarios WHERE id_user = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$stmt->bind_result($name_user, $foto, $permisos_acceso);
$stmt->fetch();
$stmt->close();

// Si el usuario no tiene foto, usar una imagen por defecto
$foto_path = $foto ? 'img/user/' . $foto : 'img/user/default.jpg';

// Verificar si se ha recibido un ID de sanción para eliminar
if (isset($_GET['id_sancion'])) {
    $id_sancion = $_GET['id_sancion'];

    // Eliminar la sanción de la base de datos
    $query_delete = "DELETE FROM sancion WHERE id_sancion = ?";
    $stmt = $conn->prepare($query_delete);
    $stmt->bind_param("i", $id_sancion);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Sanción eliminada correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar la sanción. Intente nuevamente.";
    }
    $stmt->close();
} else {
    $_SESSION['error'] = "No se especificó una sanción para eliminar.";
}

// Redirigir a la página de sanciones
header("Location: vista_sancion.php");
exit();
?>
