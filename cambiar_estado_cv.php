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

// Verificar si se pasa el ID del curriculum por la URL
if (isset($_GET['id_cv'])) {
    $id_cv = $_GET['id_cv'];

    // Obtener el estado actual del currículum
    $query = "SELECT estado FROM curriculum WHERE id_cv = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cv);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $estado_actual = $row['estado'];

        // Determinar el próximo estado
        $proximo_estado = 'pendiente'; // Valor predeterminado por seguridad
        switch ($estado_actual) {
            case 'pendiente':
                $proximo_estado = 'aprobado';
                break;
            case 'aprobado':
                $proximo_estado = 'rechazado';
                break;
            case 'rechazado':
                $proximo_estado = 'aprobado';
                break;
        }

        // Actualizar el estado en la base de datos
        $query = "UPDATE curriculum SET estado = ?, id_user = ? WHERE id_cv = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sii", $proximo_estado, $id_user, $id_cv);

        if ($stmt->execute()) {
            $_SESSION['success'] = "El estado del currículum ha sido actualizado a '{$proximo_estado}'.";
        } else {
            $_SESSION['error'] = "Ocurrió un error al actualizar el estado del currículum.";
        }
    } else {
        $_SESSION['error'] = "No se encontró el currículum especificado.";
    }

    $stmt->close();
    header("Location: vista_curriculum.php");
    exit();
} else {
    $_SESSION['error'] = "Faltan parámetros para actualizar el estado del currículum.";
    header("Location: vista_curriculum.php");
}
?>
