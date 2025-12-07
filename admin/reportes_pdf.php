<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";
require_once __DIR__ . "/../fpdf/fpdf.php";

requiere_rol(1);

$mes     = $_GET['mes'] ?? '';
$anio    = $_GET['anio'] ?? '';
$obra    = $_GET['obra_id'] ?? '';
$estado  = $_GET['estado'] ?? '';
$soporte = $_GET['soporte'] ?? '';

$filtro = " WHERE 1 ";

if ($mes)     $filtro .= " AND MONTH(i.fecha_registro) = " . intval($mes);
if ($anio)    $filtro .= " AND YEAR(i.fecha_registro)  = " . intval($anio);
if ($obra)    $filtro .= " AND i.obra_id = " . intval($obra);
if ($estado)  $filtro .= " AND i.estado = " . $pdo->quote($estado);

if ($soporte) $filtro .= " AND i.asignado_a = " . intval($soporte);

$sql = "
SELECT 
    i.id,
    o.nombre AS obra,
    u.nombre AS creador,
    s.nombre AS soporte,
    i.descripcion,
    i.estado,
    i.fecha_registro
FROM incidencias i
JOIN obras o ON o.id = i.obra_id
JOIN usuarios u ON u.id = i.registrado_por
LEFT JOIN usuarios s ON s.id = i.asignado_a
$filtro
ORDER BY i.id DESC
";

$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);



$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFillColor(230, 230, 230);
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 12, utf8_decode("REPORTE DE INCIDENCIAS"), 0, 1, 'C');

$pdf->Ln(2);

$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, "Filtros aplicados", 0, 1);

$pdf->SetFont('Arial', '', 10);

$pdf->SetFillColor(245, 245, 245);
$pdf->SetDrawColor(200, 200, 200);
$pdf->SetLeftMargin(10);

$pdf->Cell(0, 7, utf8_decode(" - Mes:     " . ($mes     ?: "Todos")), 1, 1, 'L', true);
$pdf->Cell(0, 7, utf8_decode(" - Año:     " . ($anio    ?: "Todos")), 1, 1, 'L', true);
$pdf->Cell(0, 7, utf8_decode(" - Obra:    " . ($obra    ?: "Todas")), 1, 1, 'L', true);
$pdf->Cell(0, 7, utf8_decode(" - Estado:  " . ($estado  ?: "Todos")), 1, 1, 'L', true);
$pdf->Cell(0, 7, utf8_decode(" - Soporte: " . ($soporte ?: "Todos")), 1, 1, 'L', true);

$pdf->Ln(5);


$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(210, 210, 210);
$pdf->SetDrawColor(160, 160, 160);

$pdf->Cell(12, 8, "ID", 1, 0, 'C', true);
$pdf->Cell(40, 8, "Obra", 1, 0, 'C', true);
$pdf->Cell(35, 8, "Registrado por", 1, 0, 'C', true);
$pdf->Cell(35, 8, "Soporte", 1, 0, 'C', true);
$pdf->Cell(25, 8, "Estado", 1, 0, 'C', true);
$pdf->Cell(35, 8, "Fecha", 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);

$fill = false;
foreach ($data as $row) {
    $pdf->SetFillColor($fill ? 245 : 255);

    $pdf->Cell(12, 7, $row['id'], 1, 0, 'C', true);
    $pdf->Cell(40, 7, utf8_decode($row['obra']), 1, 0, 'L', true);
    $pdf->Cell(35, 7, utf8_decode($row['creador']), 1, 0, 'L', true);
    $pdf->Cell(35, 7, utf8_decode($row['soporte'] ?: "No asignado"), 1, 0, 'L', true);
    $pdf->Cell(25, 7, utf8_decode($row['estado']), 1, 0, 'C', true);
    $pdf->Cell(35, 7, $row['fecha_registro'], 1, 1, 'C', true);

    $fill = !$fill;
}

$pdf->Ln(4);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 7, utf8_decode("Generado automáticamente por SIRIO • " . date("d/m/Y H:i")), 0, 1, 'R');

$pdf->Output();
exit;

