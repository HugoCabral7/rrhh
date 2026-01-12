<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Verificar si se ha proporcionado el ID del descuento
if (isset($_GET['id_descuento']) && is_numeric($_GET['id_descuento'])) {
    $id_descuento = (int)$_GET['id_descuento'];

    // Verificar si el descuento existe
    $query = "SELECT id_descuento FROM descuentos WHERE id_descuento = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_descuento);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // El descuento existe, proceder a eliminarlo
        $stmt->free_result();

        $delete_query = "DELETE FROM descuentos WHERE id_descuento = ?";
        $delete_stmt = $conn->prepare($delete_query);
        $delete_stmt->bind_param("i", $id_descuento);

        if ($delete_stmt->execute()) {
            $_SESSION['success'] = "Descuento eliminado con éxito.";
        } else {
            $_SESSION['error'] = "Hubo un error al eliminar el descuento. Intenta nuevamente.";
        }

        $delete_stmt->close();
    } else {
        // Si no se encuentra el descuento
        $_SESSION['error'] = "Descuento no encontrado.";
    }

    $stmt->close();
} else {
    $_SESSION['error'] = "ID de descuento no válido.";
}

// Redirigir al listado de descuentos
header("Location: vista_descuento.php");
exit();
?>
