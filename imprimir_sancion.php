<?php
session_start();
require 'conexion.php';
require('libs/fpdf/fpdf.php');  // Incluir FPDF

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID de la sanción
if (isset($_GET['id_sancion'])) {
    $id_sancion = (int)$_GET['id_sancion'];

    // Obtener los detalles de la sanción
    $query = "SELECT s.id_sancion, s.fecha_sancion, s.inicio_sancion, s.fin_sancion, s.estado, ts.descrip_sancion, 
                     m.motivo_descrip, p.nombre, p.apellido
              FROM sancion s
              INNER JOIN tipo_sancion ts ON s.id_tp_sancion = ts.id_tp_sancion
              INNER JOIN motivo m ON s.id_motivo = m.id_motivo
              INNER JOIN contrato c ON s.id_contrato = c.id_contrato
              INNER JOIN persona p ON c.id_persona = p.id_persona
              WHERE s.id_sancion = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_sancion);
    $stmt->execute();
    $stmt->bind_result($id_sancion, $fecha_sancion, $inicio_sancion, $fin_sancion, $estado, $descrip_sancion, $motivo_descrip, $nombre, $apellido);
    $stmt->fetch();
    $stmt->close();
} else {
    $_SESSION['error'] = "ID de sanción no proporcionado.";
    header("Location: vista_sancion.php");
    exit();
}

// Crear el PDF
$pdf = new FPDF();
$pdf->AddPage();

// Título del documento
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Sancion de ' . $nombre . ' ' . $apellido, 0, 1, 'C');

// Espacio en blanco
$pdf->Ln(10);

// Detalles de la sanción
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Nombre:', 0, 0);
$pdf->Cell(0, 10, $nombre . ' ' . $apellido, 0, 1);
$pdf->Cell(40, 10, 'Tipo de Sancion:', 0, 0);
$pdf->Cell(0, 10, $descrip_sancion, 0, 1);
$pdf->Cell(40, 10, 'Motivo:', 0, 0);
$pdf->Cell(0, 10, $motivo_descrip, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Sancion:', 0, 0);
$pdf->Cell(0, 10, $fecha_sancion, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Inicio:', 0, 0);
$pdf->Cell(0, 10, $inicio_sancion, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Fin:', 0, 0);
$pdf->Cell(0, 10, $fin_sancion, 0, 1);
$pdf->Cell(40, 10, 'Estado:', 0, 0);
$pdf->Cell(0, 10, ucfirst($estado), 0, 1);

// Espacio para las firmas
$pdf->Ln(15);

// Espacio para el texto debajo de las firmas
$pdf->Ln(10);

// Nombres debajo de las líneas de firma
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(90, 10, '______________________', 0, 0, 'C');
$pdf->Cell(0, 10, '_______________________', 0, 1, 'C');  // Línea en blanco

// Nombres de los firmantes
$pdf->SetFont('Arial', 'I', 12);
$pdf->Cell(90, 10, 'Firma del Responsable de RRHH', 0, 0, 'C');
$pdf->Cell(0, 10, 'Firma del Empleado', 0, 1, 'C');

// Salida del PDF
$pdf->Output();
?>
