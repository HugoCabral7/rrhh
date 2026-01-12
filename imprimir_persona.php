<?php
require('libs/fpdf/fpdf.php');
require('conexion.php');

// Crear instancia de FPDF
$pdf = new FPDF();
$pdf->AddPage();

// Título
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Listado de Personas', 0, 1, 'C'); // Título centrado

// Configurar la fuente para el contenido
$pdf->SetFont('Arial', '', 12);

// Encabezados de la tabla
$pdf->Ln(10); // Espacio después del título
$pdf->SetFillColor(200, 200, 200); // Color de fondo para encabezados
$pdf->Cell(60, 10, 'Nombre y Apellido', 1, 0, 'C', true);
$pdf->Cell(40, 10, 'Telefono', 1, 0, 'C', true);
$pdf->Cell(60, 10, 'Email', 1, 0, 'C', true);
$pdf->Cell(30, 10, 'CI', 1, 0, 'C', true);
$pdf->Ln(); // Salto de línea para separar encabezados de datos

// Obtener los datos de todas las personas
$query = "SELECT nombre, apellido, telefono, email, ci FROM persona";
$stmt = $conn->prepare($query);
$stmt->execute();
$stmt->bind_result($nombre, $apellido, $telefono, $email, $ci);

// Agregar los datos de cada persona en la tabla
while ($stmt->fetch()) {
    $nombre_completo = $nombre . ' ' . $apellido;

    // Calcular la altura requerida para la fila
    $alturas = [];
    $alturas[] = $pdf->GetStringWidth($nombre_completo) / 60; // Ancho de la celda Nombre y Apellido
    $alturas[] = $pdf->GetStringWidth($telefono) / 40;         // Ancho de la celda Teléfono
    $alturas[] = $pdf->GetStringWidth($email) / 60;            // Ancho de la celda Email
    $alturas[] = $pdf->GetStringWidth($ci) / 30;               // Ancho de la celda CI

    $altura_maxima = ceil(max($alturas) * 10); // Multiplicar por 10 (altura base por línea)

    // Imprimir la fila con ajuste dinámico
    $x = $pdf->GetX();
    $y = $pdf->GetY();

    // Nombre y Apellido
    $pdf->MultiCell(60, 10, $nombre_completo, 1, 'L');
    $pdf->SetXY($x + 60, $y);

    // Telefono
    $x = $pdf->GetX();
    $pdf->MultiCell(40, 10, $telefono, 1, 'C');
    $pdf->SetXY($x + 40, $y);

    // Email
    $x = $pdf->GetX();
    $pdf->MultiCell(60, 10, $email, 1, 'L');
    $pdf->SetXY($x + 60, $y);

    // CI
    $x = $pdf->GetX();
    $pdf->MultiCell(30, 10, $ci, 1, 'C');
    $pdf->Ln($altura_maxima); // Salto dinámico basado en la altura máxima
}

$stmt->close();

// Salida del archivo PDF
$pdf->Output();
?>
