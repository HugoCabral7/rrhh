<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado un id_persona a través de GET
if (isset($_GET['id_persona'])) {
    $id_persona = $_GET['id_persona'];

    // Preparar y ejecutar la consulta DELETE para eliminar a la persona
    $query = "DELETE FROM persona WHERE id_persona = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_persona);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Persona eliminada correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar la persona. Intente nuevamente.";
    }
    $stmt->close();
} else {
    $_SESSION['error'] = "No se proporcionó un ID de persona válido.";
}

// Redirigir a la vista de personas
header("Location: vista_persona.php");
exit();
?>
