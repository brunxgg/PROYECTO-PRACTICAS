<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(1);

header("Content-Type: text/csv; charset=UTF-8");
header("Content-Disposition: attachment; filename=reporte_incidencias.csv");

echo "\xEF\xBB\xBF";

$mes     = $_GET['mes'] ?? '';
$anio    = $_GET['anio'] ?? '';
$obra    = $_GET['obra'] ?? '';
$estado  = $_GET['estado'] ?? '';
$soporte = $_GET['soporte'] ?? '';

$filtro = " WHERE 1 ";

if ($mes)     $filtro .= " AND MONTH(i.fecha_registro) = $mes ";
if ($anio)    $filtro .= " AND YEAR(i.fecha_registro)  = $anio ";
if ($obra)    $filtro .= " AND i.obra_id               = $obra ";
if ($estado)  $filtro .= " AND i.estado                = '$estado' ";
if ($soporte) $filtro .= " AND i.asignado_a            = $soporte ";

$sql = "
SELECT 
    i.id,
    o.nombre AS obra,
    u.nombre AS creador,
    s.nombre AS soporte,
    i.descripcion,
    i.estado,
    i.prioridad,
    i.fecha_registro
FROM incidencias i
JOIN obras o ON o.id = i.obra_id
JOIN usuarios u ON u.id = i.registrado_por
LEFT JOIN usuarios s ON s.id = i.asignado_a
$filtro
ORDER BY i.id DESC
";

$data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$salida = fopen("php://output", "w");

fputcsv($salida, [
    "ID",
    "OBRA",
    "CREADOR",
    "SOPORTE",
    "DESCRIPCION",
    "ESTADO",
    "PRIORIDAD",
    "FECHA REGISTRO"
]);

foreach ($data as $row) {
    fputcsv($salida, [
        $row['id'],
        $row['obra'],
        $row['creador'],
        $row['soporte'] ?: "SIN ASIGNAR",
        $row['descripcion'],
        $row['estado'],
        $row['prioridad'],
        $row['fecha_registro']
    ]);
}

fclose($salida);
exit;
