<?php
require('fpdf.php');

$idventa = $_GET['idventa'] ?? 0;

$conn = new mysqli("localhost","root","","tienda");
if($conn->connect_errno){
    echo "No hay conexión: (" . $conn->connect_errno . ") " . $conn->connect_error;
}

$conn->set_charset("utf8");

// Crear PDF
$pdf = new FPDF();
$pdf->AddPage();

// ======== ENCABEZADO MORADO SUAVE ========
$pdf->SetFillColor(180,150,255); // morado claro pastel
$pdf->Rect(0,0,210,25,'F');

$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(0,20,'REPORTE DE VENTA',0,1,'C');

$pdf->Ln(5);

// ======== CONSULTA ========
$sql = "SELECT cliente.nombre AS ncliente,
               vendedor.nombre AS nvendedor,
               venta.fechahora,
               venta.tipopago,
               producto.nombre,
               producto.precio,
               detalle_venta.cantidad
        FROM cliente,vendedor,venta,detalle_venta,producto
        WHERE cliente.idcliente=venta.idcliente 
          AND vendedor.idvendedor=venta.idvendedor 
          AND detalle_venta.idventa=venta.idventa 
          AND detalle_venta.idproducto=producto.idproducto 
          AND venta.idventa=$idventa";

$resultado = mysqli_query($conn,$sql);

$suma = 0;

// Obtener primera fila
$primero = mysqli_fetch_assoc($resultado);
mysqli_data_seek($resultado, 0);

$ncliente = $primero['ncliente'];
$nvendedor = $primero['nvendedor'];
$fecha    = $primero['fechahora'];
$tipopago = $primero['tipopago'];

// ======== INFORMACIÓN GENERAL EN TARJETA MORADA ========
$pdf->SetFont('Arial','B',12);
$pdf->SetTextColor(60,0,90); // morado oscuro elegante

$pdf->SetFillColor(240,230,255); // morado muy suave
$pdf->Rect(10,40,190,30,'F');

$pdf->SetXY(15,45);
$pdf->Cell(40,8,'Cliente:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(100,8,$ncliente,0,1);

$pdf->SetXY(15,52);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,8,'Vendedor:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(100,8,$nvendedor,0,1);

$pdf->SetXY(120,45);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,8,'Fecha:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,8,$fecha,0,1);

$pdf->SetXY(120,52);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(30,8,'Pago:',0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,8,$tipopago,0,1);

$pdf->Ln(20);

// ======== TABLA DETALLE (COLOR MORADO) ========
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(180,150,255); // encabezado morado claro
$pdf->SetTextColor(255,255,255);

$pdf->Cell(70,10,'Producto',1,0,'C',true);
$pdf->Cell(30,10,'Cantidad',1,0,'C',true);
$pdf->Cell(40,10,'Precio',1,0,'C',true);
$pdf->Cell(40,10,'Subtotal',1,1,'C',true);

// Filas
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

while($mostrar = mysqli_fetch_array($resultado)){
    $nombre    = $mostrar['nombre'];
    $cantidad  = $mostrar['cantidad'];
    $precio    = $mostrar['precio'];
    $subtotal  = $cantidad * $precio;
    $suma     += $subtotal;

    // Fila alternada lavanda
    $pdf->SetFillColor(245,240,255); // lavanda muy suave

    $pdf->Cell(70,10,$nombre,1,0,'L',true);
    $pdf->Cell(30,10,$cantidad,1,0,'C',true);
    $pdf->Cell(40,10,number_format($precio,2),1,0,'R',true);
    $pdf->Cell(40,10,number_format($subtotal,2),1,1,'R',true);
}

// ======== TOTAL ========
$pdf->Ln(5);
$pdf->SetFont('Arial','B',16);
$pdf->SetTextColor(100,0,150); // morado oscuro elegante

$pdf->Cell(140,12,'TOTAL:',0,0,'R');
$pdf->Cell(40,12,'S/ '.number_format($suma,2),0,1,'R');

// ======== PIE ========
$pdf->Ln(8);
$pdf->SetFont('Arial','I',11);
$pdf->SetTextColor(120,0,150);
$pdf->Cell(0,10,'Reporte generado automaticamente.',0,1,'C');

$pdf->Output();
?>