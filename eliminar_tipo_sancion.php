<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id del cargo para eliminar
if (isset($_GET['id_tp_sancion'])) {
    $id_cargo = $_GET['id_tp_sancion'];

    // Eliminar el cargo de la base de datos
    $query = "DELETE FROM tipo_sancion WHERE id_tp_sancion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cargo);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Tipo de sancion eliminado correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar el tipo de sancion. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la tabla de cargos
header("Location: vista_tipo_sancion.php");
exit();
?>
