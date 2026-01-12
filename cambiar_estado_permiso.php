<?php
session_start();
require 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario logueado
$id_user = $_SESSION['id_user'];

// Obtener el ID del permiso y el nuevo estado
if (isset($_GET['id_permiso']) && isset($_GET['estado'])) {
    $id_permiso = (int)$_GET['id_permiso'];
    $estado = $_GET['estado'];

    // Obtener el estado actual del permiso
    $query = "SELECT estado FROM permiso WHERE id_permiso = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_permiso);
    $stmt->execute();
    $stmt->bind_result($estado_actual);
    $stmt->fetch();
    $stmt->close();

    // Validar y cambiar el estado del permiso
    if ($estado_actual == 'pendiente' && $estado == 'aprobado') {
        // Cambiar de Pendiente a Aprobado
        $query_update = "UPDATE permiso SET estado = 'aprobado', id_user = ? WHERE id_permiso = ?";
    } elseif ($estado_actual == 'aprobado' && $estado == 'rechazado') {
        // Cambiar de Aprobado a Rechazado
        $query_update = "UPDATE permiso SET estado = 'rechazado', id_user = ? WHERE id_permiso = ?";
    } elseif ($estado_actual == 'rechazado' && $estado == 'aprobado') {
        // Cambiar de Rechazado a Aprobado
        $query_update = "UPDATE permiso SET estado = 'aprobado', id_user = ? WHERE id_permiso = ?";
    } else {
        $_SESSION['error'] = "Estado no válido o transición no permitida.";
        header("Location: vista_permiso.php");
        exit();
    }

    // Ejecutar la actualización del estado y registrar el ID del usuario que cambió el estado
    $stmt = $conn->prepare($query_update);
    $stmt->bind_param("ii", $id_user, $id_permiso);
    $stmt->execute();
    $stmt->close();

    // Mensaje de éxito
    $_SESSION['success'] = "El estado del permiso se ha actualizado correctamente.";
} else {
    $_SESSION['error'] = "Faltan parámetros para actualizar el estado.";
}

// Redirigir de vuelta a la página de listado
header("Location: vista_permiso.php");
exit();
?>
