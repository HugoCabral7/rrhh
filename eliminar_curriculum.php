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

// Verificar si se ha proporcionado un ID de currículum
if (isset($_GET['id_cv']) && is_numeric($_GET['id_cv'])) {
    $id_cv = (int)$_GET['id_cv'];

    // Comprobar si el currículum existe en la base de datos
    $query = "SELECT id_cv FROM curriculum WHERE id_cv = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cv);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // El currículum existe, proceder con la eliminación
        $query = "DELETE FROM curriculum WHERE id_cv = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $id_cv);

        if ($stmt->execute()) {
            // Si se eliminó exitosamente, redirigir con mensaje de éxito
            $_SESSION['success'] = "El currículum se ha eliminado correctamente.";
        } else {
            // Si hubo un error al eliminar
            $_SESSION['error'] = "Hubo un error al intentar eliminar el currículum.";
        }
    } else {
        // Si no se encuentra el currículum en la base de datos
        $_SESSION['error'] = "El currículum no existe.";
    }

    $stmt->close();
} else {
    // Si no se ha proporcionado un ID de currículum válido
    $_SESSION['error'] = "No se proporcionó un currículum válido para eliminar.";
}

// Redirigir de vuelta a la página de administración de currículums
header("Location: vista_curriculum.php");
exit();
?>
