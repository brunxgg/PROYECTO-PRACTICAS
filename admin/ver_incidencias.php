<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(1); 

$titulo = "Detalle de Incidencia";
include __DIR__ . '/../header.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<div class='alert alert-danger'>No se especificó una incidencia válida.</div>";
    echo "<a href='/sirio/admin/listar_incidencias.php' class='btn btn-outline-dark'>Volver</a>";
    include __DIR__ . '/../footer.php';
    exit;
}

$stmt = $pdo->prepare("
    SELECT i.*, 
           u.nombre AS creador,
           o.nombre AS obra,
           s.nombre AS soporte_asignado
    FROM incidencias i
    JOIN usuarios u ON u.id = i.registrado_por
    JOIN obras o ON o.id = i.obra_id
    LEFT JOIN usuarios s ON s.id = i.asignado_a
    WHERE i.id = ?
");
$stmt->execute([$id]);
$incidencia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$incidencia) {
    echo "<div class='alert alert-danger'>La incidencia no existe.</div>";
    echo "<a href='/sirio/admin/listar_incidencias.php' class='btn btn-outline-dark'>Volver</a>";
    include __DIR__ . '/../footer.php';
    exit;
}

$evidencias_super = $pdo->prepare("SELECT * FROM evidencias WHERE incidencia_id = ? AND tipo = 'incidencia'");
$evidencias_super->execute([$id]);
$imagenes_incidencia = $evidencias_super->fetchAll(PDO::FETCH_ASSOC);

$evidencias_sol = $pdo->prepare("SELECT * FROM evidencias WHERE incidencia_id = ? AND tipo = 'solucion'");
$evidencias_sol->execute([$id]);
$imagenes_solucion = $evidencias_sol->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
.img-thumb {
    width: 120px;
    height: 110px;
    object-fit: cover;
    cursor: pointer;
    border-radius: 6px;
    transition: 0.2s;
}
.img-thumb:hover {
    transform: scale(1.05);
    box-shadow: 0 0 10px #0003;
}
</style>

<div class="card p-4">

    <h3 class="mb-4 text-primary">Detalle de Incidencia</h3>

    <div class="row mb-3">
        <div class="col-md-6">
            <p><strong>ID:</strong> <?= $incidencia['id'] ?></p>
            <p><strong>Obra:</strong> <?= $incidencia['obra'] ?></p>
            <p><strong>Descripción:</strong> <?= nl2br($incidencia['descripcion']) ?></p>
            <p><strong>Creado por:</strong> <?= $incidencia['creador'] ?></p>
        </div>

        <div class="col-md-6">
            <?php
                $estado = strtolower($incidencia['estado']);
                $badge = "secondary";

                if ($estado === "registrada")         $badge = "warning";
                if ($estado === "asignada")           $badge = "info";
                if ($estado === "en proceso")         $badge = "primary";
                if ($estado === "solucionada")        $badge = "success";
                if ($estado === "solucion_reportada") $badge = "success";
                if ($estado === "cerrada")            $badge = "dark";
            ?>

            <p><strong>Estado:</strong> 
                <span class="badge bg-<?= $badge ?> px-3 py-2">
                    <?= strtoupper($incidencia['estado']) ?>
                </span>
            </p>

            <p><strong>Fecha Registro:</strong> <?= $incidencia['fecha_registro'] ?></p>

            <?php if ($incidencia['soporte_asignado']): ?>
                <p><strong>Soporte asignado:</strong> <?= $incidencia['soporte_asignado'] ?></p>
            <?php else: ?>
                <p><strong>Soporte asignado:</strong> <span class="text-muted">No asignado</span></p>
            <?php endif; ?>

            <?php if (!empty($incidencia['fecha_resolucion'])): ?>
                <p><strong>Fecha solución:</strong> <?= $incidencia['fecha_resolucion'] ?></p>
            <?php else: ?>
                <p><strong>Fecha solución:</strong> <span class="text-muted">Aún no solucionada</span></p>
            <?php endif; ?>
        </div>
    </div>

    <hr>

    <h4 class="mt-4">Evidencias de la Incidencia</h4>

    <?php if (empty($imagenes_incidencia)): ?>
        <p class="text-muted">No se adjuntaron imágenes.</p>
    <?php else: ?>
        <?php foreach ($imagenes_incidencia as $img): ?>
            <img src="/sirio/evidencias/<?= $img['ruta'] ?>" 
                 class="img-thumb me-2 mb-2"
                 onclick="verImagen('/sirio/evidencias/<?= $img['ruta'] ?>')">
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>

    <h4 class="mt-4">🛠️ Evidencias de la Solución</h4>

    <?php if (empty($imagenes_solucion)): ?>
        <p class="text-muted">Aún no hay imágenes de solución.</p>
    <?php else: ?>
        <?php foreach ($imagenes_solucion as $img): ?>
            <img src="/sirio/evidencias/<?= $img['ruta'] ?>" 
                 class="img-thumb me-2 mb-2"
                 onclick="verImagen('/sirio/evidencias/<?= $img['ruta'] ?>')">
        <?php endforeach; ?>
    <?php endif; ?>

    <hr>

    <a href="/sirio/admin/listar_incidencias.php" class="btn btn-outline-dark px-4 mt-3">Volver</a>
</div>

<div class="modal fade" id="modalImagen" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <img id="imagenAmpliada" style="width:100%; border-radius:10px;">
        </div>
    </div>
</div>

<script>
function verImagen(ruta) {
    document.getElementById("imagenAmpliada").src = ruta;
    let modal = new bootstrap.Modal(document.getElementById("modalImagen"));
    modal.show();
}
</script>

<?php include __DIR__ . '/../footer.php'; ?>
