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

// Obtener el ID de la vacación y el nuevo estado
if (isset($_GET['id_vacacion']) && isset($_GET['estado'])) {
    $id_vacacion = (int)$_GET['id_vacacion'];
    $estado = $_GET['estado'];

    // Obtener el estado actual de la vacación
    $query = "SELECT estado FROM vacaciones WHERE id_vacaciones = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_vacacion);
    $stmt->execute();
    $stmt->bind_result($estado_actual);
    $stmt->fetch();
    $stmt->close();

    // Validar y cambiar el estado de la vacación
    if ($estado_actual == 'pendiente' && $estado == 'aprobado') {
        // Cambiar de Pendiente a Aprobado
        $query_update = "UPDATE vacaciones SET estado = 'aprobado', id_user = ? WHERE id_vacaciones = ?";
    } elseif ($estado_actual == 'aprobado' && $estado == 'rechazado') {
        // Cambiar de Aprobado a Rechazado
        $query_update = "UPDATE vacaciones SET estado = 'rechazado', id_user = ? WHERE id_vacaciones = ?";
    } elseif ($estado_actual == 'rechazado' && $estado == 'aprobado') {
        // Cambiar de Rechazado a Aprobado
        $query_update = "UPDATE vacaciones SET estado = 'aprobado', id_user = ? WHERE id_vacaciones = ?";
    } else {
        $_SESSION['error'] = "Estado no válido o transición no permitida.";
        header("Location: vista_vacacion.php");
        exit();
    }

    // Ejecutar la actualización del estado y registrar el ID del usuario que cambió el estado
    $stmt = $conn->prepare($query_update);
    $stmt->bind_param("ii", $id_user, $id_vacacion);
    $stmt->execute();
    $stmt->close();

    // Mensaje de éxito
    $_SESSION['success'] = "El estado de la solicitud de vacaciones se ha actualizado correctamente.";
} else {
    $_SESSION['error'] = "Faltan parámetros para actualizar el estado.";
}

// Redirigir de vuelta a la página de listado
header("Location: vista_vacacion.php");
exit();
?>
