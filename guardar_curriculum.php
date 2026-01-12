<?php
// Incluir archivo de conexión
include 'conexion.php';

// Iniciar sesión para usar variables de sesión
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $cv_nombre = mysqli_real_escape_string($conn, $_POST['cv_nombre']);
    $cv_apellido = mysqli_real_escape_string($conn, $_POST['cv_apellido']);
    $cv_fecha_nacimiento = $_POST['cv_fecha_nacimiento'];
    $id_ciudad = intval($_POST['id_ciudad']);
    $cv_telefono = mysqli_real_escape_string($conn, $_POST['cv_telefono']);
    $cv_email = mysqli_real_escape_string($conn, $_POST['cv_email']);
    $cv_ci = mysqli_real_escape_string($conn, $_POST['cv_ci']);
    $archivo = $_FILES['archivo'];

    // Validar edad
    $edad = date_diff(date_create($cv_fecha_nacimiento), date_create('now'))->y;
    if ($edad < 18) {
        $_SESSION['mensaje'] = "No se permite registrar currículum de personas menores de 18 años.";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: registrar_curriculum.php");
        exit();
    }

    // Comprobar si la cédula, teléfono o correo ya existen en la base de datos
    $query_check = "SELECT * FROM curriculum WHERE cv_ci = '$cv_ci' OR cv_telefono = '$cv_telefono' OR cv_email = '$cv_email'";
    $result_check = mysqli_query($conn, $query_check);
    
    if (mysqli_num_rows($result_check) > 0) {
        $_SESSION['mensaje'] = "Error: La cédula de identidad, teléfono o correo electrónico ya están registrados.";
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: registrar_curriculum.php");
        exit();
    }

    // Procesar el archivo
    $directorio_destino = "uploads/";
    if (!is_dir($directorio_destino)) {
        mkdir($directorio_destino, 0777, true);
    }

    // Usar el nombre original del archivo
    $nombre_archivo = basename($archivo['name']);
    $ruta_archivo = $directorio_destino . $nombre_archivo;

    if (move_uploaded_file($archivo['tmp_name'], $ruta_archivo)) {
        // Guardar en la base de datos, solo se guarda el nombre del archivo
        $estado = 'pendiente'; // Estado inicial
        $id_user = null; // Reemplazar con el ID del usuario si corresponde

        // Consulta de inserción utilizando CURDATE() para la fecha de registro
        $query_insert = "INSERT INTO curriculum (cv_nombre, cv_apellido, cv_fecha_nacimiento, id_ciudad, cv_telefono, cv_email, cv_ci, archivo, estado, id_user, fecha_registro)
                         VALUES ('$cv_nombre', '$cv_apellido', '$cv_fecha_nacimiento', $id_ciudad, '$cv_telefono', '$cv_email', '$cv_ci', '$nombre_archivo', '$estado', '$id_user', CURDATE())";

        if (mysqli_query($conn, $query_insert)) {
            $_SESSION['mensaje'] = "Currículum registrado exitosamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al registrar el currículum: " . mysqli_error($conn);
            $_SESSION['tipo_mensaje'] = "error";
        }
    } else {
        $_SESSION['mensaje'] = "Error al subir el archivo.";
        $_SESSION['tipo_mensaje'] = "error";
    }

    header("Location: registrar_curriculum.php");
    exit();
} else {
    $_SESSION['mensaje'] = "Acceso no permitido.";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: registrar_curriculum.php");
    exit();
}

// Cerrar la conexión
mysqli_close($conn);
?>
