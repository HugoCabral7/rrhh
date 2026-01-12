<?php
session_start();
require 'conexion.php'; // Conexión a la base de datos

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID del usuario logueado
$id_user = $_SESSION['id_user'];

// Verificar si se ha recibido el ID del contrato
if (isset($_GET['id_contrato'])) {
    $id_contrato = (int)$_GET['id_contrato'];

    // Obtener el estado actual del contrato
    $query = "SELECT estado FROM contrato WHERE id_contrato = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_contrato);
    $stmt->execute();
    $stmt->bind_result($estado_actual);
    $stmt->fetch();
    $stmt->close();

    // Determinar el siguiente estado cíclico
    switch ($estado_actual) {
        case 'Pendiente':
            $nuevo_estado = 'Activo';
            break;
        case 'Activo':
            $nuevo_estado = 'Anulado';
            break;
        case 'Anulado':
            $nuevo_estado = 'Terminado';
            break;
        case 'Terminado':
            $nuevo_estado = 'Activo';
            break;
        default:
            // Si no hay estado válido, redirigir con mensaje de error
            $_SESSION['error'] = "Estado del contrato inválido.";
            header("Location: vista_contrato.php");
            exit();
    }

    // Actualizar el estado en la base de datos y registrar el id_user que hizo el cambio
    $query = "UPDATE contrato SET estado = ?, id_user = ? WHERE id_contrato = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sii", $nuevo_estado, $id_user, $id_contrato);

    if ($stmt->execute()) {
        // Redirigir al usuario con un mensaje de éxito
        $_SESSION['success'] = "Estado del contrato actualizado a '$nuevo_estado'.";
        header("Location: vista_contrato.php");
        exit();
    } else {
        // Redirigir al usuario con un mensaje de error
        $_SESSION['error'] = "Error al actualizar el estado del contrato.";
        header("Location: vista_contrato.php");
        exit();
    }

} else {
    // Si no se pasan los parámetros necesarios, redirigir con mensaje de error
    $_SESSION['error'] = "Faltan parámetros para cambiar el estado.";
    header("Location: vista_contrato.php");
    exit();
}
