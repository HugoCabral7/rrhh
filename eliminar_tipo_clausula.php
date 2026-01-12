<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si el ID de la cláusula fue enviado
if (isset($_GET['id_tp_clausula'])) {
    $id_tp_clausula = $_GET['id_tp_clausula'];

    // Consultar si el tipo de cláusula existe
    $query = "SELECT * FROM tp_clausula WHERE id_tp_clausula = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_tp_clausula);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Eliminar el tipo de cláusula
        $query_delete = "DELETE FROM tp_clausula WHERE id_tp_clausula = ?";
        $stmt_delete = $conn->prepare($query_delete);
        $stmt_delete->bind_param("i", $id_tp_clausula);

        if ($stmt_delete->execute()) {
            // Redirigir con mensaje de éxito
            $_SESSION['success'] = "El tipo de cláusula se ha eliminado correctamente.";
        } else {
            // Redirigir con mensaje de error
            $_SESSION['error'] = "Hubo un problema al eliminar el tipo de cláusula.";
        }
        $stmt_delete->close();
    } else {
        // Redirigir con mensaje de error si no se encuentra el tipo de cláusula
        $_SESSION['error'] = "El tipo de cláusula no existe.";
    }
    $stmt->close();
} else {
    // Redirigir con mensaje de error si no se pasa el id_tp_clausula
    $_SESSION['error'] = "No se ha proporcionado un ID válido.";
}

// Redirigir de vuelta a la página principal
header("Location: vista_tipo_clausula.php");
exit();
?>
