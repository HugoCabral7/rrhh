<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id de la cláusula para eliminar
if (isset($_GET['id_clausula'])) {
    $id_clausula = $_GET['id_clausula'];

    // Eliminar la cláusula de la base de datos
    $query = "DELETE FROM clausulas WHERE id_clausula = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_clausula);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Cláusula eliminada correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar la cláusula. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la tabla de cláusulas
header("Location: vista_clausula.php");
exit();
?>
