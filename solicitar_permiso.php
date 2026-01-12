<?php
session_start();
require 'conexion.php'; // Incluir la conexión a la base de datos

// Variables de estado para mostrar mensajes
$mensaje_error = "";
$mensaje_exito = "";
$persona = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener el CI ingresado
    $ci = $_POST['ci'];

    if (!empty($ci)) {
        // Consultar si existe una persona con ese CI y si tiene contrato activo
        $query = "
            SELECT p.nombre, p.apellido, c.estado, c.id_contrato
            FROM persona p
            JOIN contrato c ON p.id_persona = c.id_persona
            WHERE p.ci = ? AND c.estado = 'activo'
        ";

        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $ci);
        $stmt->execute();
        $stmt->bind_result($nombre, $apellido, $estado, $id_contrato);

        if ($stmt->fetch()) {
            // Si encuentra un contrato activo, mostrar el formulario de solicitud de permiso
            $persona = [
                'nombre' => $nombre,
                'apellido' => $apellido,
                'id_contrato' => $id_contrato
            ];
        } else {
            $mensaje_error = "No se encontró un contrato activo para el CI ingresado.";
        }
        $stmt->close();
    } else {
        $mensaje_error = "Por favor, ingrese un número de CI.";
    }
}

// Mostrar mensaje de error si existe
if (isset($_SESSION['error'])) {
    $mensaje_error = $_SESSION['error'];
    unset($_SESSION['error']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar Permiso</title>
    <link rel="icon" href="img/favicon.png" type="image/png">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="css/sb-admin-2.min.css" rel="stylesheet">

<style>
    /* Fondo general con un degradado suave */
body {
    background: linear-gradient(135deg, #f3f4f7, #e6e9ef);
    font-family: 'Roboto', sans-serif;
    color: #333;
    margin: 0;
    padding: 0;
}

/* Estilo para el contenedor principal */
.container {
    max-width: 800px;
    margin: 30px auto;
    padding: 30px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Encabezado */
h1 {
    font-size: 28px;
    font-weight: bold;
    color: #4e73df;
    margin-bottom: 20px;
}

/* Estilo para los mensajes de alerta */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 5px;
    font-size: 16px;
}

/* Estilo para los mensajes de éxito */
.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}

/* Estilo para los mensajes de error */
.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

/* Estilo para los formularios */
form .form-group {
    margin-bottom: 20px;
}

form label {
    font-size: 16px;
    font-weight: 600;
    color: #555;
}

form input, form select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 8px;
    border: 1px solid #ddd;
    font-size: 16px;
}

form input:focus, form select:focus {
    outline: none;
    border-color: #4e73df;
    box-shadow: 0 0 5px rgba(78, 115, 223, 0.5);
}

/* Botones con estilo moderno */
button, .btn {
    padding: 12px 20px;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #4e73df;
    border: none;
    color: white;
}

.btn-primary:hover {
    background-color: #2e59d9;
}

.btn-success {
    background-color: #28a745;
    border: none;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
}

/* Efecto en el título */
h3 {
    font-size: 22px;
    color: #333;
    margin-bottom: 15px;
    border-bottom: 2px solid #f1f1f1;
    padding-bottom: 10px;
}

/* Estilo para el footer */
.footer {
    color: black;
    text-align: center; /* Centrar el texto horizontalmente */
    padding: 15px 0; /* Espaciado interno */
    font-size: 14px;
    position: relative;
    bottom: 0;
    width: 100%;
    margin-top: 30px;
    border-top: 1px solid #ccc;
}

</style>

</head>
<body>

<div class="container">

    <h1 class="h3 mb-4 text-gray-800">Solicitud de Permiso</h1>

    <!-- Mostrar mensaje de error -->
    <?php if ($mensaje_error): ?>
        <div class="alert alert-danger"><?php echo $mensaje_error; ?></div>
    <?php endif; ?>

    <!-- Mostrar mensaje de éxito -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo $_SESSION['success']; ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <!-- Formulario para ingresar CI -->
    <?php if (!$persona): ?>
        <form action="solicitar_permiso.php" method="POST">
            <div class="form-group">
                <label for="ci">Ingrese su CI</label>
                <input type="text" class="form-control" id="ci" name="ci" required>
            </div>
            <button type="submit" class="btn btn-primary">Verificar</button>
            <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php';">Cancelar</button>
        </form>
    <?php endif; ?>

    <!-- Si se encuentra un contrato activo, mostrar los datos y formulario de solicitud -->
    <?php if ($persona): ?>
        <h3>Datos de la persona</h3>
        <p><strong>Nombre:</strong> <?php echo $persona['nombre']; ?> <?php echo $persona['apellido']; ?></p>

        <h3>Formulario de Solicitud de Permiso</h3>
        <form action="procesar_permiso.php" method="POST">
            <input type="hidden" name="id_contrato" value="<?php echo $persona['id_contrato']; ?>">
            <div class="form-group">
                <label for="fecha_inicio">Fecha de inicio del permiso</label>
                <input type="date" class="form-control" id="fecha_inicio" name="fecha_inicio" required>
            </div>
            <div class="form-group">
                <label for="fecha_fin">Fecha de fin del permiso</label>
                <input type="date" class="form-control" id="fecha_fin" name="fecha_fin" required>
            </div>
            <div class="form-group">
                <label for="id_tipo_permiso">Tipo de Permiso</label>
                <select class="form-control" id="id_tipo_permiso" name="id_tipo_permiso" required>
                    <?php
                    // Consultar los tipos de permiso disponibles
                    $query_tipo_permiso = "SELECT id_tipo_permiso, descrip_permiso FROM tipo_permiso";
                    $result_tipo_permiso = $conn->query($query_tipo_permiso);
                    while ($row = $result_tipo_permiso->fetch_assoc()) {
                        echo "<option value='" . $row['id_tipo_permiso'] . "'>" . $row['descrip_permiso'] . "</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="form-group">
                <label for="id_motivo">Motivo del Permiso</label>
                <select class="form-control" id="id_motivo" name="id_motivo" required>
                    <?php
                    // Consultar los motivos de permiso disponibles
                    $query_motivo = "SELECT id_motivo, motivo_descrip FROM motivo";
                    $result_motivo = $conn->query($query_motivo);
                    while ($row = $result_motivo->fetch_assoc()) {
                        echo "<option value='" . $row['id_motivo'] . "'>" . $row['motivo_descrip'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn btn-success">Solicitar Permiso</button>
            <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </form>
    <?php endif; ?>
</div>

<script src="vendor/jquery/jquery.min.js"></script>
<script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="js/sb-admin-2.min.js"></script>

        <div class="footer">
            Copyright © 2025 Todos los derechos reservados | Sistema RRHH
        </div>

</body>
</html>
