<?php
// Asegúrate de que no haya output antes de este punto
error_reporting(E_ALL);
ini_set('display_errors', 0);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/ItemManagementModel.php';
require_once __DIR__ . '/../lib/fpdf.php';

// Conexión a la base de datos
$db = getDBConnection();
$itemManagementModel = new ItemManagementModel($db);

class PDF extends FPDF
{
    function Header()
    {
        $this->SetFont('Arial','B',15);
        $this->Cell(80);
        $this->Cell(30,10,'Reporte de Ítems Registrados',0,0,'C');
        $this->Ln(20);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Página '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

// Encabezados de la tabla
$pdf->Cell(10,10,'ID',1);
$pdf->Cell(40,10,'Nombre',1);
$pdf->Cell(60,10,'Descripción',1);
$pdf->Cell(25,10,'Precio',1);
$pdf->Cell(25,10,'Stock',1);
$pdf->Cell(30,10,'Imagen',1);
$pdf->Ln();

$pdf->SetFont('Arial','',11);

// Obtener todos los ítems
$items = $itemManagementModel->getAllItems();

foreach($items as $item) {
    $pdf->Cell(10,10,$item['id'],1);
    $pdf->Cell(40,10,mb_convert_encoding($item['nombre'], 'ISO-8859-1', 'UTF-8'),1);
    $descripcion = strlen($item['descripcion']) > 35 ? substr($item['descripcion'], 0, 35) . '...' : $item['descripcion'];
    $pdf->Cell(60,10,mb_convert_encoding($descripcion, 'ISO-8859-1', 'UTF-8'),1);
    $pdf->Cell(25,10,'$' . number_format($item['precio'], 2, ',', '.'),1);
    $pdf->Cell(25,10,$item['stock'],1);
    $pdf->Cell(30,10,!empty($item['imagen']) ? 'Sí' : 'No',1);
    $pdf->Ln();
}

// Asegúrate de que no haya output antes de este punto
ob_end_clean();

$pdf->Output('D', 'reporte_items.pdf');
exit;

