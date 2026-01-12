<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id del cargo para eliminar
if (isset($_GET['id_tp_contrato'])) {
    $id_cargo = $_GET['id_tp_contrato'];

    // Eliminar el cargo de la base de datos
    $query = "DELETE FROM tipo_contrato WHERE id_tp_contrato = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cargo);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Tipo de contrato eliminado correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar el tipo de contrato. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la tabla de cargos
header("Location: vista_tp_contrato.php");
exit();
?>
