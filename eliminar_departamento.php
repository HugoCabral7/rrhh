<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha pasado el id del cargo para eliminar
if (isset($_GET['id_departamento'])) {
    $id_cargo = $_GET['id_departamento'];

    // Eliminar el cargo de la base de datos
    $query = "DELETE FROM departamento WHERE id_departamento = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cargo);

    if ($stmt->execute()) {
        $_SESSION['success'] = "Departamento eliminado correctamente.";
    } else {
        $_SESSION['error'] = "Error al eliminar el departamento. Intente nuevamente.";
    }
    $stmt->close();
}

// Redirigir a la página de la tabla de cargos
header("Location: vista_departamento.php");
exit();
?>
