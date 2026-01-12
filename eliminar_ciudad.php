<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id de la ciudad para eliminar
if (isset($_GET['id_ciudad'])) {
    $id_ciudad = $_GET['id_ciudad'];

    // Eliminar la ciudad de la base de datos
    $query = "DELETE FROM ciudad WHERE id_ciudad = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_ciudad);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Ciudad eliminada correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar la ciudad. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la lista de ciudades
header("Location: vista_ciudad.php");
exit();
?>
