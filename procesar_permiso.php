<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_contrato = $_POST['id_contrato'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $id_tipo_permiso = $_POST['id_tipo_permiso'];
    $id_motivo = $_POST['id_motivo'];

    // Validar que las fechas no se superpongan con otro permiso para el mismo contrato
    $query_check = "
        SELECT COUNT(*) 
        FROM permiso 
        WHERE id_contrato = ? 
        AND estado IN ('pendiente', 'activo') 
        AND (
            (fecha_inicio <= ? AND fecha_fin >= ?) 
            OR 
            (fecha_inicio <= ? AND fecha_fin >= ?)
        )
    ";
    $stmt_check = $conn->prepare($query_check);
    $stmt_check->bind_param("issss", $id_contrato, $fecha_inicio, $fecha_inicio, $fecha_fin, $fecha_fin);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        // Si ya existe un permiso en esas fechas, mostrar un mensaje de error
        $_SESSION['error'] = "Ya existe un permiso registrado en el rango de fechas proporcionado.";
        header("Location: solicitar_permiso.php");
        exit();
    }

    // Insertar el permiso con estado pendiente
    $query_insert = "INSERT INTO permiso (id_contrato, id_tipo_permiso, id_motivo, fecha_inicio, fecha_fin, fecha_solicitud, estado) VALUES (?, ?, ?, ?, ?, NOW(), 'pendiente')";
    $stmt_insert = $conn->prepare($query_insert);
    $stmt_insert->bind_param("iiiss", $id_contrato, $id_tipo_permiso, $id_motivo, $fecha_inicio, $fecha_fin);
    
    if ($stmt_insert->execute()) {
        $_SESSION['success'] = "Permiso registrado correctamente. Estado: Pendiente.";
    } else {
        $_SESSION['error'] = "Error al registrar el permiso. Intente nuevamente.";
    }
    
    $stmt_insert->close();
    header("Location: solicitar_permiso.php");
    exit();
}
