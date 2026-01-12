<?php
session_start();
require('libs/fpdf/fpdf.php');
require 'conexion.php';

// Verificar si el usuario está logueado
if (!isset($_SESSION['id_user'])) {
    header("Location: index.php?error=sesion_expirada");
    exit();
}

// Obtener los datos del formulario
$persona_id = $_GET['persona'];
$mes = $_GET['mes']; // El formato será "YYYY-MM"

// Convertir el mes a fecha de inicio y fin
$fecha_inicio = $mes . '-01';
$fecha_fin = date('Y-m-t', strtotime($fecha_inicio)); // Último día del mes

// Crear una instancia de FPDF
$pdf = new FPDF('L');
$pdf->AddPage();

// Establecer título del reporte
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(280, 10, 'Reporte de Asistencias', 0, 1, 'C');

// Establecer la fuente para el cuerpo del reporte
$pdf->SetFont('Arial', '', 12);

// Encabezado de la tabla
$pdf->Cell(70, 10, 'Nombre y Apellido', 1);
$pdf->Cell(50, 10, 'Cargo', 1);
$pdf->Cell(50, 10, 'Hora de Entrada', 1);
$pdf->Cell(50, 10, 'Hora de Salida', 1);
$pdf->Cell(30, 10, 'Estado', 1);
$pdf->Ln();

// Obtener las asistencias de la persona seleccionada para el mes
$query = "SELECT p.nombre, p.apellido, c.descrip_cargo, a.hora_entrada, a.hora_salida, a.estado 
          FROM asistencia a
          JOIN contrato co ON a.id_contrato = co.id_contrato
          JOIN persona p ON co.id_persona = p.id_persona
          JOIN cargo c ON co.id_cargo = c.id_cargo
          WHERE co.id_persona = ? 
          AND DATE(a.hora_entrada) BETWEEN ? AND ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iss", $persona_id, $fecha_inicio, $fecha_fin);
$stmt->execute();
$stmt->bind_result($nombre, $apellido, $descrip_cargo, $hora_entrada, $hora_salida, $estado);

// Imprimir los resultados en el reporte
while ($stmt->fetch()) {
    $pdf->Cell(70, 10, $nombre . ' ' . $apellido, 1);
    $pdf->Cell(50, 10, $descrip_cargo, 1);
    $pdf->Cell(50, 10, $hora_entrada, 1);
    $pdf->Cell(50, 10, $hora_salida, 1);
    $pdf->Cell(30, 10, ucfirst($estado), 1);
    $pdf->Ln();
}

// Cerrar la consulta
$stmt->close();

// Generar el archivo PDF y enviarlo al navegador
$pdf->Output();
?>
