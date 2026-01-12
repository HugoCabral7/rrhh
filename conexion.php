<?php
// Datos de conexión
$host = "localhost"; // Cambia según tu servidor
$user = "root"; // Cambia según tu usuario
$password = ""; // Cambia según tu contraseña
$database = "rrhh1"; // Cambia al nombre de tu base de datos

// Crear conexión
$conn = new mysqli($host, $user, $password, $database);  // Cambié $conexion a $conn

// Verificar conexión
if ($conn->connect_error) {
    die("Error en la conexión a la base de datos: " . $conn->connect_error);  // Cambié $conexion a $conn
}

// Configurar el conjunto de caracteres para evitar problemas con UTF-8
if (!$conn->set_charset("utf8")) {  // Cambié $conexion a $conn
    die("Error cargando el conjunto de caracteres utf8: " . $conn->error);  // Cambié $conexion a $conn
}
?>
