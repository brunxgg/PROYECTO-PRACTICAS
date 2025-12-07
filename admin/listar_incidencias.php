<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(1);

$titulo = "Listado de Incidencias";
include __DIR__ . '/../header.php';

$stmt = $pdo->query("
    SELECT i.*, 
           u.nombre AS creador,
           o.nombre AS obra,
           s.nombre AS soporte_asignado
    FROM incidencias i
    JOIN usuarios u ON u.id = i.registrado_por
    JOIN obras o ON o.id = i.obra_id
    LEFT JOIN usuarios s ON s.id = i.asignado_a
    ORDER BY i.id DESC
");

$incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.badge {
    color: #fff !important;
    font-size: 0.85rem;
}

.table td {
    vertical-align: middle;
}
</style>

<div class="card p-4">

    <h3 class="mb-4">Listado de Incidencias</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Obra</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Creado por</th>
                    <th>Soporte Asignado</th>
                    <th>Fecha</th>
                    <th style="width:120px;">Acción</th>
                </tr>
            </thead>

            <tbody>

            <?php if (empty($incidencias)): ?>

                <tr>
                    <td colspan="8" class="text-center text-muted py-4">
                        No se encontraron incidencias registradas.
                    </td>
                </tr>

            <?php else: ?>

                <?php foreach ($incidencias as $i): ?>

                <?php
                    $estado = strtolower($i['estado']);
                    $class = "secondary";

                    if ($estado === "registrada")          $class = "warning";
                    if ($estado === "asignada")            $class = "info";
                    if ($estado === "en proceso")          $class = "primary";
                    if ($estado === "solucionada")         $class = "success";
                    if ($estado === "solucion_reportada")  $class = "success";
                    if ($estado === "cerrada")             $class = "dark";
                ?>

                <tr>
                    <td><?= $i['id'] ?></td>
                    <td><?= $i['obra'] ?></td>
                    <td><?= nl2br($i['descripcion']) ?></td>

                    <td>
                        <span class="badge bg-<?= $class ?> px-3 py-2">
                            <?= strtoupper($i['estado']) ?>
                        </span>
                    </td>

                    <td><?= $i['creador'] ?></td>

                    <td>
                        <?= $i['soporte_asignado'] ? $i['soporte_asignado'] : "<span class='text-muted'>No asignado</span>" ?>
                    </td>

                    <td><?= $i['fecha_registro'] ?></td>

                    <td>
                        <a href="/sirio/admin/ver_incidencias.php?id=<?= $i['id'] ?>" 
                           class="btn btn-sm btn-outline-secondary w-100">
                            Ver
                        </a>
                    </td>
                </tr>

                <?php endforeach; ?>

            <?php endif; ?>

            </tbody>

        </table>
    </div>

    <div class="text-end mt-3">
        <a href="/sirio/admin/panel.php" class="btn btn-outline-dark px-4">Volver</a>
    </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
