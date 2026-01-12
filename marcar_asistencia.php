<?php
session_start();
include 'conexion.php';

// Verificamos si el CI ha sido ingresado
if (isset($_POST['ci'])) {
    $ci = $_POST['ci'];
    
    // Consulta para verificar si existe un contrato activo para esta persona
    $query = "SELECT p.id_persona, p.nombre, p.apellido, c.id_contrato, c.estado 
              FROM persona p 
              JOIN contrato c ON p.id_persona = c.id_persona 
              WHERE p.ci = '$ci' AND c.estado = 'activo' LIMIT 1";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['persona'] = $row; // Guardamos los datos de la persona y contrato
        $persona_id = $row['id_persona'];
        $nombre = $row['nombre'];
        $apellido = $row['apellido'];
        $id_contrato = $row['id_contrato'];
    } else {
        $error = "No se encontró un contrato activo para este CI.";
    }
}

if (isset($_POST['entrada'])) {
    // Si se registra la entrada
    $id_contrato = $_SESSION['persona']['id_contrato'];
    
    // Consulta para insertar la entrada y usar NOW() para la hora de entrada
    $query = "INSERT INTO asistencia (estado, id_contrato, hora_entrada) 
              VALUES ('entrada', '$id_contrato', NOW())";

    if (!mysqli_query($conn, $query)) {
        die('Error en la consulta de entrada: ' . mysqli_error($conn));
    }

    $_SESSION['mensaje'] = "Hora de entrada registrada.";
    $_SESSION['tipo_mensaje'] = 'success';
}

if (isset($_POST['salida'])) {
    // Si se registra la salida
    $id_contrato = $_SESSION['persona']['id_contrato'];
    
    // Consulta para actualizar la hora de salida
    $query = "UPDATE asistencia 
              SET hora_salida = CURRENT_TIMESTAMP, estado = 'salida' 
              WHERE id_contrato = '$id_contrato' AND estado = 'entrada' 
              ORDER BY id_asistencia DESC LIMIT 1";
    
    if (!mysqli_query($conn, $query)) {
        die('Error en la consulta de salida: ' . mysqli_error($conn));
    }

    $_SESSION['mensaje'] = "Hora de salida registrada.";
    $_SESSION['tipo_mensaje'] = 'success';
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reloj Biométrico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .form-container { max-width: 500px; margin: auto; padding: 20px; background-color: #fff; border-radius: 10px; box-shadow: 0 0 15px rgba(0, 0, 0, 0.1); }
        .footer { text-align: center; margin-top: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="container my-5">
    <div class="form-container">
        <h2 class="text-center">Registrar Asistencia</h2>

        <!-- Mostrar mensaje de confirmación -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert <?= $_SESSION['tipo_mensaje'] === 'success' ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show text-center" role="alert">
                <?= $_SESSION['mensaje'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
            <?php unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']); ?>
        <?php endif; ?>

        <!-- Formulario de entrada de CI -->
        <form method="POST" action="marcar_asistencia.php">
            <div class="mb-3">
                <label for="ci" class="form-label">Ingrese su CI:</label>
                <input type="text" class="form-control" id="ci" name="ci" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Buscar</button>
        </form>
        
        <!-- Agregar el botón Cancelar -->
        <a href="index.php" class="btn btn-secondary btn-block mt-3">Cancelar</a>

        <?php if (isset($nombre)): ?>
        <!-- Mostrar nombre y apellido y opción de marcar entrada o salida -->
        <div class="mt-4">
            <h4 class="text-center"><?= $nombre . ' ' . $apellido ?></h4>
            <form method="POST" action="marcar_asistencia.php">
                <?php
                    // Verificar si la persona ya tiene una hora de entrada registrada y mostrar la opción de salida
                    $query_asistencia = "SELECT id_asistencia, estado, hora_entrada FROM asistencia WHERE id_contrato = '$id_contrato' ORDER BY id_asistencia DESC LIMIT 1";
                    $result_asistencia = mysqli_query($conn, $query_asistencia);
                    $asistencia = mysqli_fetch_assoc($result_asistencia);
                ?>
                
                <?php if ($asistencia && $asistencia['estado'] == 'entrada'): ?>
                    <!-- Si ya marcó entrada, mostrar la hora de entrada y opción para marcar salida -->
                    <p>Hora de entrada: <?= $asistencia['hora_entrada'] ?></p>
                    <button type="submit" name="salida" class="btn btn-danger btn-block">Registrar Hora de Salida</button>
                <?php else: ?>
                    <!-- Si no, mostrar opción para marcar entrada -->
                    <button type="submit" name="entrada" class="btn btn-success btn-block">Registrar Hora de Entrada</button>
                <?php endif; ?>
            </form>
        </div>
        <?php endif; ?>

    </div>
</div>

<div class="footer">
    Copyright © 2025 Todos los derechos reservados | Sistema RRHH
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
