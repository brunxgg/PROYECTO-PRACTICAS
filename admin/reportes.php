<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(1);


$estadosBD = $pdo->query("
    SHOW COLUMNS FROM incidencias LIKE 'estado'
")->fetch(PDO::FETCH_ASSOC);

preg_match("/enum\((.*)\)/", $estadosBD['Type'], $matches);

$estadosArray = array_map(function ($v) {
    return trim($v, "'");
}, explode(",", $matches[1]));



$mes     = $_GET['mes'] ?? '';
$anio    = $_GET['anio'] ?? '';
$obra    = $_GET['obra_id'] ?? '';
$estado  = $_GET['estado'] ?? '';
$soporte = $_GET['soporte'] ?? '';

$filtro = " WHERE 1 ";

if ($mes)     $filtro .= " AND MONTH(i.fecha_registro) = $mes ";
if ($anio)    $filtro .= " AND YEAR(i.fecha_registro)  = $anio ";
if ($obra)    $filtro .= " AND i.obra_id               = $obra ";
if ($estado)  $filtro .= " AND i.estado                = " . $pdo->quote($estado);
if ($soporte) $filtro .= " AND i.asignado_a            = $soporte ";

$sql = "
SELECT 
    i.id,
    o.nombre AS obra,
    u.nombre AS creador,
    s.nombre AS soporte,
    i.tipo,
    i.prioridad,
    i.descripcion,
    i.estado,
    i.fecha_registro,
    i.fecha_resolucion
FROM incidencias i
JOIN obras o ON o.id = i.obra_id
JOIN usuarios u ON u.id = i.registrado_por
LEFT JOIN usuarios s ON s.id = i.asignado_a
$filtro
ORDER BY i.id DESC
";

$incidencias = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

$obras = $pdo->query("SELECT * FROM obras")->fetchAll(PDO::FETCH_ASSOC);
$soportes = $pdo->query("SELECT * FROM usuarios WHERE rol_id = 3")->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Reportes de Incidencias</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="card shadow-sm">
            <div class="card-body">

                <h2 class="text-primary mb-3">Reportes de Incidencias</h2>
                <p class="text-muted">Filtre, analice y exporte las incidencias registradas.</p>

                <form method="GET" class="row gy-3">

                    <div class="col-md-2">
                        <label class="form-label">Mes</label>
                        <select name="mes" class="form-select">
                            <option value="">Todos</option>
                            <?php for ($m = 1; $m <= 12; $m++) : ?>
                                <option value="<?= $m ?>" <?= ($m == $mes) ? 'selected' : '' ?>>
                                    <?= $m ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Año</label>
                        <select name="anio" class="form-select">
                            <option value="">Todos</option>
                            <?php for ($a = 2023; $a <= 2025; $a++) : ?>
                                <option value="<?= $a ?>" <?= ($a == $anio) ? 'selected' : '' ?>>
                                    <?= $a ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Obra</label>
                        <select name="obra_id" class="form-select">
                            <option value="">Todas</option>
                            <?php foreach ($obras as $o) : ?>
                                <option value="<?= $o['id'] ?>" <?= ($obra == $o['id']) ? 'selected' : '' ?>>
                                    <?= $o['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach ($estadosArray as $e) : ?>
                                <option value="<?= $e ?>" <?= ($estado == $e) ? "selected" : "" ?>>
                                    <?= $e ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Soporte</label>
                        <select name="soporte" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach ($soportes as $s) : ?>
                                <option value="<?= $s['id'] ?>" <?= ($soporte == $s['id']) ? 'selected' : '' ?>>
                                    <?= $s['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 mt-3">
                        <button type="submit" class="btn btn-primary">
                            🔍 Filtrar
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <div class="card shadow-sm mt-4">
            <div class="card-body">

                <h3 class="mb-3 text-dark">Resultados</h3>

                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Obra</th>
                                <th>Registrado por</th>
                                <th>Soporte</th>
                                <th>Tipo</th>
                                <th>Prioridad</th>
                                <th>Descripción</th>
                                <th>Estado</th>
                                <th>Fecha Registro</th>
                                <th>Fecha Resolución</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($incidencias as $i) : ?>
                                <tr>
                                    <td><?= $i['id'] ?></td>
                                    <td><?= $i['obra'] ?></td>
                                    <td><?= $i['creador'] ?></td>
                                    <td><?= $i['soporte'] ?: '—' ?></td>
                                    <td><?= $i['tipo'] ?></td>
                                    <td><?= $i['prioridad'] ?></td>
                                    <td><?= $i['descripcion'] ?></td>
                                    <td><?= $i['estado'] ?></td>
                                    <td><?= $i['fecha_registro'] ?></td>
                                    <td><?= $i['fecha_resolucion'] ?: '-' ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>

                <div class="mt-3 d-flex gap-3">
                    <a class="btn btn-danger"
                        href="reportes_pdf.php?<?= http_build_query($_GET) ?>" target="_blank">
                        Exportar PDF
                    </a>

                    <a class="btn btn-success"
                        href="reportes_excel.php?<?= http_build_query($_GET) ?>">
                        Exportar Excel
                    </a>
                </div>

                <div class="mt-4">
                    <a href="/sirio/admin/panel.php" class="btn btn-secondary">
                        Volver al Panel
                    </a>
                </div>

            </div>
        </div>

    </div>

</body>

</html>
