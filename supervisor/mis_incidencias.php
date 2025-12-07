<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(2);

$titulo = "Mis Incidencias";
include __DIR__ . '/../header.php';

$usuario_id = $_SESSION['usuario']['id'];

$filtro = $_GET['estado'] ?? "todos";

$query = "
    SELECT i.*, o.nombre AS obra
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    WHERE i.registrado_por = ?
";

$params = [$usuario_id];

if ($filtro !== "todos") {
    $query .= " AND i.estado = ?";
    $params[] = $filtro;
}

$query .= " ORDER BY i.id DESC";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card p-4">

    <h3 class="mb-4">Mis Incidencias</h3>

    <form method="get" class="row mb-4">
        <div class="col-md-4">
            <label class="form-label">Filtrar por estado:</label>
            <select name="estado" class="form-select" onchange="this.form.submit()">
                <option value="todos" <?= $filtro=="todos" ? "selected" : "" ?>>Todas</option>
                <option value="Registrada" <?= $filtro=="Registrada" ? "selected" : "" ?>>Registrada</option>
                <option value="Asignada" <?= $filtro=="Asignada" ? "selected" : "" ?>>Asignada</option>
                <option value="Solucionada" <?= $filtro=="Solucionada" ? "selected" : "" ?>>Solucionada</option>
            </select>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Obra</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                </tr>
            </thead>

            <tbody>
            <?php if (empty($incidencias)): ?>
                <tr>
                    <td colspan="4" class="text-center text-muted">
                        No se encontraron incidencias con el filtro seleccionado.
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($incidencias as $i): ?>
                <tr>
                    <td><?= $i['id'] ?></td>
                    <td><?= $i['obra'] ?></td>
                    <td><?= nl2br($i['descripcion']) ?></td>
                    <td>
                        <?php
                            $est = strtolower($i['estado']);
                            $badge = "secondary";

                            if ($est == "registrada") $badge = "warning";
                            if ($est == "asignada")   $badge = "info";
                            if ($est == "solucionada") $badge = "success";
                        ?>
                        <span class="badge bg-<?= $badge ?> px-3 py-2"><?= $i['estado'] ?></span>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="text-end mt-3">
        <a href="/sirio/supervisor/panel.php" class="btn btn-outline-dark px-4">Volver</a>
    </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
