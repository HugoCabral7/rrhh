<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id del cargo para eliminar
if (isset($_GET['id_motivo'])) {
    $id_cargo = $_GET['id_motivo'];

    // Eliminar el cargo de la base de datos
    $query = "DELETE FROM motivo WHERE id_motivo = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cargo);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Motivo eliminado correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar el motivo. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la tabla de cargos
header("Location: vista_motivo.php");
exit();
?>
