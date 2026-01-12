<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario desde la sesión
$id_user = $_SESSION['id_user'];

// Verificar si se ha recibido el ID del contrato
if (isset($_GET['id_contrato'])) {
    $id_contrato = $_GET['id_contrato'];

    // Comprobar si el contrato existe antes de eliminarlo
    $query = "SELECT id_contrato FROM contrato WHERE id_contrato = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_contrato);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Si el contrato existe, proceder con la eliminación
        $stmt->close();
        
        // Eliminar el contrato
        $query_delete = "DELETE FROM contrato WHERE id_contrato = ?";
        $stmt_delete = $conn->prepare($query_delete);
        $stmt_delete->bind_param("i", $id_contrato);
        
        if ($stmt_delete->execute()) {
            $_SESSION['success'] = "Contrato eliminado correctamente.";
            header("Location: vista_contrato.php");
            exit();
        } else {
            $_SESSION['error'] = "Hubo un error al eliminar el contrato.";
        }

        $stmt_delete->close();
    } else {
        // Si el contrato no existe
        $_SESSION['error'] = "Contrato no encontrado.";
    }
} else {
    // Si no se pasa un ID de contrato
    $_SESSION['error'] = "ID de contrato no válido.";
}

// Redirigir a la vista de contratos en caso de error
header("Location: vista_contrato.php");
exit();
