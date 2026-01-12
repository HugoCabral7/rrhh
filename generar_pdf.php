<?php
require('libs/fpdf/fpdf.php'); // Incluir la librería FPDF

// Verificar si se ha recibido el CI por GET
if (isset($_GET['ci'])) {
    $ci = $_GET['ci'];

    // Realizar la consulta para obtener la información del empleado
    require 'conexion.php'; // Incluir la conexión a la base de datos

    $sql = "
    SELECT
        p.nombre,
        p.apellido,
        p.fecha_nacimiento,
        p.telefono,
        p.email,
        p.ci,
        c.fecha_inicio AS contrato_fecha_inicio,
        c.fecha_fin AS contrato_fecha_fin,
        c.salario,
        c.jornada,
        c.estado AS estado_contrato,
        ca.descrip_cargo,
        tc.tp_contrato,
        ci.ciudad_descrip,
        d.depart_descrip,
        (SELECT COUNT(*) FROM asistencia a WHERE a.id_contrato = c.id_contrato) AS cantidad_asistencias,
        (SELECT COUNT(*) FROM descuentos d WHERE d.id_contrato = c.id_contrato) AS cantidad_descuentos,
        (SELECT COUNT(*) FROM permiso p2 WHERE p2.id_contrato = c.id_contrato AND p2.estado = 'Aprobado') AS cantidad_permisos_aprobados,
        (SELECT COUNT(*) FROM sancion s WHERE s.id_contrato = c.id_contrato AND s.estado = 'Cumplida') AS cantidad_sanciones_cumplidas,
        (SELECT SUM(DATEDIFF(v.fecha_fin, v.fecha_inicio)) FROM vacaciones v WHERE v.id_contrato = c.id_contrato AND v.estado = 'Aprobado') AS cantidad_dias_vacaciones
    FROM persona p
    JOIN contrato c ON p.id_persona = c.id_persona
    JOIN cargo ca ON c.id_cargo = ca.id_cargo
    JOIN tipo_contrato tc ON c.id_tp_contrato = tc.id_tp_contrato
    LEFT JOIN ciudad ci ON p.id_ciudad = ci.id_ciudad
    LEFT JOIN departamento d ON ci.id_departamento = d.id_departamento
    WHERE p.ci = ?
    AND c.estado = 'Activo';
    ";

    // Preparar y ejecutar la consulta SQL
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('s', $ci);  // 's' para string (CI)
    $stmt->execute();
    $resultado = $stmt->get_result();
    $empleado_info = $resultado->fetch_assoc();
    $stmt->close();

    // Si no se encuentra información, mostrar un error
    if (!$empleado_info) {
        echo "No se encontró información para el CI ingresado o el contrato no está activo.";
        exit();
    }

    // Crear una nueva instancia de FPDF
    $pdf = new FPDF();
    $pdf->AddPage(); // Añadir una página al PDF

    // Establecer la fuente para el título
    $pdf->SetFont('Arial', 'B', 16);

    // Título del documento
    $pdf->Cell(200, 10, 'Informacion del Empleado', 0, 1, 'C');
    $pdf->Ln(10); // Salto de línea

    // Establecer la fuente para el contenido
    $pdf->SetFont('Arial', '', 12);

    // Imprimir la información del empleado
    $pdf->Cell(50, 10, 'Nombre: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['nombre'] . ' ' . $empleado_info['apellido'], 0, 1);

    $pdf->Cell(50, 10, 'CI: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['ci'], 0, 1);

    $pdf->Cell(50, 10, 'Fecha de Nacimiento: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['fecha_nacimiento'], 0, 1);

    $pdf->Cell(50, 10, 'Ciudad: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['ciudad_descrip'], 0, 1);

    $pdf->Cell(50, 10, 'Departamento: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['depart_descrip'], 0, 1);

    $pdf->Cell(50, 10, 'Telefono: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['telefono'], 0, 1);

    $pdf->Cell(50, 10, 'Email: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['email'], 0, 1);

    $pdf->Cell(50, 10, 'Fecha Inicio Contrato: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['contrato_fecha_inicio'], 0, 1);

    $pdf->Cell(50, 10, 'Fecha Fin Contrato: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['contrato_fecha_fin'], 0, 1);

    $pdf->Cell(50, 10, 'Salario: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['salario'], 0, 1);

    $pdf->Cell(50, 10, 'Jornada: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['jornada'], 0, 1);

    $pdf->Cell(50, 10, 'Tipo de Contrato: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['tp_contrato'], 0, 1);

    $pdf->Cell(50, 10, 'Cargo: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['descrip_cargo'], 0, 1);

    // Detalles adicionales
    $pdf->Ln(10); // Salto de línea
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->Cell(200, 10, 'Detalles adicionales', 0, 1, 'L');
    $pdf->SetFont('Arial', '', 12);

    $pdf->Cell(50, 10, 'Asistencias: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['cantidad_asistencias'], 0, 1);

    $pdf->Cell(50, 10, 'Descuentos: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['cantidad_descuentos'], 0, 1);

    $pdf->Cell(50, 10, 'Permisos Aprobados: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['cantidad_permisos_aprobados'], 0, 1);

    $pdf->Cell(50, 10, 'Sanciones Cumplidas: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['cantidad_sanciones_cumplidas'], 0, 1);

    $pdf->Cell(50, 10, 'Dias Vacaciones: ', 0, 0);
    $pdf->Cell(150, 10, $empleado_info['cantidad_dias_vacaciones'], 0, 1);

    // Mostrar el PDF en el navegador
    $pdf->Output(); // Esto genera el archivo PDF y lo muestra en una nueva pestaña
} else {
    // Si no se ha recibido el CI, mostrar un mensaje de error
    echo "No se ha recibido el CI.";
}
?>
