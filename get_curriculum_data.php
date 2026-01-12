<?php
// get_curriculum_data.php
require 'conexion.php';

if (isset($_GET['id_cv'])) {
    $id_cv = $_GET['id_cv'];

    // Obtener los datos del curriculum solo si el estado es aprobado
    $query = "
        SELECT c.cv_nombre, c.cv_apellido, c.cv_fecha_nacimiento, c.cv_telefono, c.cv_email, c.cv_ci, 
               c.id_ciudad, ci.ciudad_descrip, ci.id_departamento, d.depart_descrip 
        FROM curriculum c
        LEFT JOIN ciudad ci ON c.id_ciudad = ci.id_ciudad
        LEFT JOIN departamento d ON ci.id_departamento = d.id_departamento
        WHERE c.id_cv = ? AND c.estado = 'aprobado'
    ";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_cv);
    $stmt->execute();
    $stmt->bind_result($cv_nombre, $cv_apellido, $cv_fecha_nacimiento, $cv_telefono, $cv_email, $cv_ci, $id_ciudad, $ciudad_descrip, $id_departamento, $depart_descrip);
    
    if ($stmt->fetch()) {
        // Enviar los datos como respuesta en formato JSON
        echo json_encode([
            'cv_nombre' => $cv_nombre,
            'cv_apellido' => $cv_apellido,
            'cv_fecha_nacimiento' => $cv_fecha_nacimiento,
            'cv_telefono' => $cv_telefono,
            'cv_email' => $cv_email,
            'cv_ci' => $cv_ci,
            'id_ciudad' => $id_ciudad,
            'ciudad_descrip' => $ciudad_descrip,
            'id_departamento' => $id_departamento,
            'depart_descrip' => $depart_descrip
        ]);
    } else {
        // Si no se encuentra el curriculum o no es aprobado, devolver null
        echo json_encode(null);
    }
    $stmt->close();
}
?>
