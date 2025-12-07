<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(1);

$obra_id = $_GET['obra_id'] ?? "";
$mes     = $_GET['mes'] ?? "";
$anio    = $_GET['anio'] ?? "";
$tipo    = $_GET['tipo'] ?? "";

$query = "
    SELECT 
        i.id,
        i.descripcion,
        i.estado,
        i.fecha_registro,
        o.nombre AS obra,
        u.nombre AS creador
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    JOIN usuarios u ON u.id = i.registrado_por
    WHERE 1=1
";

if ($obra_id != "") {
    $query .= " AND i.obra_id = " . intval($obra_id);
}

if ($mes != "") {
    $query .= " AND MONTH(i.fecha_registro) = " . intval($mes);
}

if ($anio != "") {
    $query .= " AND YEAR(i.fecha_registro) = " . intval($anio);
}

$query .= " ORDER BY i.fecha_registro DESC";

$incidencias = $pdo->query($query)->fetchAll(PDO::FETCH_ASSOC);



if ($tipo === "excel") {

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=Reporte_Incidencias.csv");

    $salida = fopen("php://output", "w");

    fputcsv($salida, ["ID", "Obra", "Descripción", "Estado", "Fecha Registro", "Creador"]);

    foreach ($incidencias as $i) {
        fputcsv($salida, [
            $i['id'],
            $i['obra'],
            $i['descripcion'],
            $i['estado'],
            $i['fecha_registro'],
            $i['creador']
        ]);
    }

    fclose($salida);
    exit;
}



if ($tipo === "pdf") {

    require_once __DIR__ . "/../fpdf/fpdf.php";

    header("Content-Type: application/pdf");
    header("Content-Disposition: inline; filename=reporte.pdf");

    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont("Arial", "B", 16);
    $pdf->Cell(0, 10, "Reporte de Incidencias", 0, 1, "C");
    $pdf->Ln(5);

    $pdf->SetFont("Arial", "", 11);

    foreach ($incidencias as $i) {
        $pdf->SetFont("Arial", "B", 11);
        $pdf->Cell(0, 7, "ID: " . $i['id'] . " | Obra: " . $i['obra'], 0, 1);

        $pdf->SetFont("Arial", "", 10);
        $pdf->MultiCell(0, 6, "Descripción: " . $i['descripcion']);
        $pdf->Cell(0, 6, "Estado: " . $i['estado'], 0, 1);
        $pdf->Cell(0, 6, "Fecha Registro: " . $i['fecha_registro'], 0, 1);
        $pdf->Cell(0, 6, "Creador: " . $i['creador'], 0, 1);

        $pdf->Ln(3);
    }

    $pdf->Output();
    exit;
}

echo "Tipo de reporte no válido.";
