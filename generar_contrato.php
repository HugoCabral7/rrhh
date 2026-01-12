<?php
require('libs/fpdf/fpdf.php');
require('conexion.php');

// Obtener el ID del contrato desde la URL
if (isset($_GET['id_contrato'])) {
    $id_contrato = $_GET['id_contrato'];

    // Crear instancia de FPDF
    $pdf = new FPDF();
    $pdf->AddPage();

    // Configurar la fuente
    $pdf->SetFont('Arial', 'B', 16);
    
    // Título del contrato
    $pdf->Cell(0, 10, 'CONTRATO DE TRABAJO', 0, 1, 'C');
    $pdf->Ln(10);

    // Obtener los datos del contrato
    $query = "SELECT c.id_contrato, c.fecha_inicio, c.fecha_fin, c.salario, c.jornada, c.estado, c.id_persona, c.id_cargo, c.id_tp_contrato,
                     p.nombre, p.apellido, p.telefono, p.email, p.ci, p.fecha_nacimiento, ci.ciudad_descrip, d.depart_descrip,
                     ca.descrip_cargo, t.tp_contrato
              FROM contrato c
              INNER JOIN persona p ON c.id_persona = p.id_persona
              INNER JOIN ciudad ci ON p.id_ciudad = ci.id_ciudad
              INNER JOIN departamento d ON ci.id_departamento = d.id_departamento
              INNER JOIN cargo ca ON c.id_cargo = ca.id_cargo
              INNER JOIN tipo_contrato t ON c.id_tp_contrato = t.id_tp_contrato
              WHERE c.id_contrato = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_contrato);
    $stmt->execute();
    $stmt->bind_result($id_contrato, $fecha_inicio, $fecha_fin, $salario, $jornada, $estado, $id_persona, $id_cargo, $id_tp_contrato,
                       $nombre, $apellido, $telefono, $email, $ci, $fecha_nacimiento, $ciudad_descrip, $depart_descrip,
                       $descrip_cargo, $tp_contrato);
    $stmt->fetch();
    $stmt->close();

    // Formatear las fechas
    $fecha_inicio = date('d/m/Y', strtotime($fecha_inicio));
    $fecha_fin = date('d/m/Y', strtotime($fecha_fin));

    // Añadir datos al PDF
    $pdf->SetFont('Arial', '', 12);
    $pdf->MultiCell(0, 10, "Entre la empresa [Nombre de la Empresa], con domicilio en [Direccion de la Empresa], representada por [Nombre del Representante], en adelante denominada 'la EMPRESA', y el trabajador/a $nombre $apellido, quien ha sido contratado en la posicion de $descrip_cargo, con CI: $ci, en la ciudad de $ciudad_descrip, $depart_descrip.", 0, 'L');
    $pdf->Ln(3);

    // Fechas
    $pdf->MultiCell(0, 10, "El presente contrato es celebrado con fecha de inicio: $fecha_inicio y con fecha de finalizacion: $fecha_fin.", 0, 'L');
    $pdf->Ln(3);

    // Condiciones laborales
    $pdf->MultiCell(0, 10, "El trabajador se compromete a trabajar en la jornada de $jornada con un salario mensual de $salario gs, de acuerdo a las condiciones de su contrato $tp_contrato.", 0, 'L');
    $pdf->Ln(10);

    // Consultar las cláusulas asociadas a este contrato (con el orden de ID de las cláusulas)
    $query_clausulas = "SELECT tp.clau_tp_descrip, cl.descrip_clau
                        FROM clausulas cl
                        INNER JOIN tp_clausula tp ON cl.id_tp_clausula = tp.id_tp_clausula
                        INNER JOIN detalle d ON cl.id_clausula = d.id_clausula
                        WHERE d.id_contrato = ?
                        ORDER BY cl.id_clausula"; // Ordenar por el ID de las cláusulas
    $stmt_clausulas = $conn->prepare($query_clausulas);
    $stmt_clausulas->bind_param("i", $id_contrato);
    $stmt_clausulas->execute();
    $stmt_clausulas->bind_result($clau_tp_descrip, $clausulas);

    // Agregar cláusulas al PDF
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->MultiCell(0, 10, "CLAUSULAS Y DECLARACIONES", 0, 'L');
    $pdf->Ln(5);

    while ($stmt_clausulas->fetch()) {
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->MultiCell(0, 10, "$clau_tp_descrip", 0, 'L');
        $pdf->Ln(5);
        $pdf->SetFont('Arial', '', 12);
        $pdf->MultiCell(0, 10, "$clausulas", 0, 'L');
        $pdf->Ln(5);
    }

    $stmt_clausulas->close();

    // Firma
    $pdf->Ln(15);
    $pdf->MultiCell(0, 10, "Firma del Trabajador: _________________  Firma de la Empresa: _________________", 0, 'C');
    $pdf->Ln(10);

    // Salida del archivo PDF
    $pdf->Output();
} else {
    echo "ID de contrato no proporcionado.";
}
?>
