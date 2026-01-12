<?php
session_start();
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_contrato = $_POST['id_contrato'];
    $fecha_inicio = $_POST['fecha_inicio'];
    $fecha_fin = $_POST['fecha_fin'];
    $id_motivo = $_POST['id_motivo'];

    // Validar que las fechas no se superpongan con otras vacaciones para el mismo contrato
    $query_check = "
        SELECT COUNT(*) 
        FROM vacaciones 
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
        // Si ya existe una solicitud de vacaciones en esas fechas, mostrar un mensaje de error
        $_SESSION['error'] = "Ya existe una solicitud de vacaciones registrada en el rango de fechas proporcionado.";
        header("Location: solicitar_vacacion.php");
        exit();
    }

    // Insertar la solicitud de vacaciones con estado pendiente
    $query_insert = "INSERT INTO vacaciones (id_contrato, id_motivo, fecha_inicio, fecha_fin, fecha_solicitud, estado) VALUES (?, ?, ?, ?, NOW(), 'pendiente')";
    $stmt_insert = $conn->prepare($query_insert);
    $stmt_insert->bind_param("iiss", $id_contrato, $id_motivo, $fecha_inicio, $fecha_fin);
    
    if ($stmt_insert->execute()) {
        $_SESSION['success'] = "Solicitud de vacaciones registrada correctamente. Estado: Pendiente.";
    } else {
        $_SESSION['error'] = "Error al registrar la solicitud de vacaciones. Intente nuevamente.";
    }
    
    $stmt_insert->close();
    header("Location: solicitar_vacacion.php");
    exit();
}
