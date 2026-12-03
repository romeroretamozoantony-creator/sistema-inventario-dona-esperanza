<?php
require('fpdf.php');

$nombre = $_POST['nombre'] ?? '';
$precio = $_POST['precio'] ?? '';
$stock  = $_POST['stock'] ?? '';
$tipo   = $_POST['tipo'] ?? '';

$pdf = new FPDF();
$pdf->AddPage();

// ======== DISEÑO DEL ENCABEZADO (MISMO ESTILO) ========
$pdf->SetFillColor(225, 210, 255); // morado claro
$pdf->Rect(0, 0, 210, 35, 'F');

$pdf->SetFont('Arial', 'B', 18);
$pdf->SetTextColor(80, 20, 140); 
$pdf->Cell(0, 20, 'REPORTE DE PRODUCTO', 0, 1, 'C');
$pdf->Ln(10);

// ======== ENCABEZADOS DE TABLA ========
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(180, 150, 220); // morado medio
$pdf->SetTextColor(255,255,255);  // texto blanco
$pdf->SetDrawColor(100, 60, 150); // bordes morados

$pdf->Cell(60, 12, 'CAMPO', 1, 0, 'C', true);
$pdf->Cell(130, 12, 'VALOR', 1, 1, 'C', true);

// ======== FILAS DE TABLA ========
$pdf->SetFont('Arial', '', 12);
$pdf->SetFillColor(240, 230, 255); // fondo suave
$pdf->SetTextColor(40,40,40);

function fila($pdf, $campo, $valor) {
    $pdf->Cell(60, 12, utf8_decode($campo), 1, 0, 'L', true);
    $pdf->Cell(130, 12, utf8_decode($valor), 1, 1, 'L', true);
}

fila($pdf, 'Nombre', $nombre);
fila($pdf, 'Precio', $precio);
fila($pdf, 'Stock', $stock);
fila($pdf, 'Tipo', $tipo);

// ======== PIE DE REPORTE ========
$pdf->Ln(15);
$pdf->SetFont('Arial', 'I', 11);
$pdf->SetTextColor(120, 70, 170);
$pdf->Cell(0, 10, 'Reporte generado automaticamente', 0, 1, 'C');

$pdf->Output();
?>
aqu