<?php
session_start();
require 'conexion.php';
require('libs/fpdf/fpdf.php');  // Incluir FPDF

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener el ID de la vacación
if (isset($_GET['id_vacacion'])) {
    $id_vacacion = (int)$_GET['id_vacacion'];

    // Obtener los detalles de la vacación
    $query = "SELECT v.id_vacaciones, v.fecha_inicio, v.fecha_fin, v.fecha_solicitud, v.estado, m.motivo_descrip, 
                     p.nombre, p.apellido, c.id_contrato
              FROM vacaciones v
              INNER JOIN motivo m ON v.id_motivo = m.id_motivo
              INNER JOIN contrato c ON v.id_contrato = c.id_contrato
              INNER JOIN persona p ON c.id_persona = p.id_persona
              WHERE v.id_vacaciones = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_vacacion);
    $stmt->execute();
    $stmt->bind_result($id_vacacion, $fecha_inicio, $fecha_fin, $fecha_solicitud, $estado, $motivo_descrip, $nombre, $apellido, $id_contrato);
    $stmt->fetch();
    $stmt->close();
} else {
    $_SESSION['error'] = "ID de vacación no proporcionado.";
    header("Location: vista_vacaciones.php");
    exit();
}

// Crear el PDF
$pdf = new FPDF();
$pdf->AddPage();

// Título del documento
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Solicitud de Vacaciones de ' . $nombre . ' ' . $apellido, 0, 1, 'C');

// Espacio en blanco
$pdf->Ln(10);

// Detalles de la vacación
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(40, 10, 'Nombre:', 0, 0);
$pdf->Cell(0, 10, $nombre . ' ' . $apellido, 0, 1);
$pdf->Cell(40, 10, 'Motivo:', 0, 0);
$pdf->Cell(0, 10, $motivo_descrip, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Inicio:', 0, 0);
$pdf->Cell(0, 10, $fecha_inicio, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Fin:', 0, 0);
$pdf->Cell(0, 10, $fecha_fin, 0, 1);
$pdf->Cell(40, 10, 'Fecha de Solicitud:', 0, 0);
$pdf->Cell(0, 10, $fecha_solicitud, 0, 1);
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
