<?php
require 'conexion.php'; // Incluir la conexión a la base de datos

// Verificar si se pasa el ID del curriculum por la URL
if (isset($_GET['id_cv'])) {
    $id_cv = $_GET['id_cv'];

    // Recuperar la ruta del archivo desde la base de datos
    $query = "SELECT archivo, cv_nombre, cv_apellido FROM curriculum WHERE id_cv = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cv);
    $stmt->execute();
    $stmt->bind_result($archivo, $cv_nombre, $cv_apellido);
    $stmt->fetch();
    $stmt->close();

    // Verificar si el archivo existe
    $file_path = 'uploads/' . $archivo;
    if (file_exists($file_path)) {
        // Mostrar el archivo PDF en el navegador
        header('Content-Type: application/pdf');
        header('Content-Disposition: inline; filename="' . basename($file_path) . '"');
        header('Content-Transfer-Encoding: binary');
        header('Accept-Ranges: bytes');

        // Leer y mostrar el archivo
        readfile($file_path);
        exit;
    } else {
        $_SESSION['error'] = "El archivo PDF no existe en la ruta: $file_path";
        // Redirigir a la vista de currículums con el mensaje de error
        header("Location: vista_curriculum.php"); 
        exit(); // Asegúrate de que no se ejecute más código
    }
} else {
    $_SESSION['error'] = "No se ha especificado un ID de curriculum.";
    // Redirigir a la vista de currículums con el mensaje de error
    header("Location: vista_curriculum.php");
    exit(); // Asegúrate de que no se ejecute más código
}
?>
