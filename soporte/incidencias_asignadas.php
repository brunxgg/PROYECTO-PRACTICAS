<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(3); 

$titulo = "Incidencias Asignadas";
include __DIR__ . '/../header.php';

$soporte_id = $_SESSION['usuario']['id'];

$stmt = $pdo->prepare("
    SELECT i.*, 
           o.nombre AS obra,
           u.nombre AS creador
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    JOIN usuarios u ON u.id = i.registrado_por
    WHERE i.asignado_a = ?
    ORDER BY i.id DESC
");
$stmt->execute([$soporte_id]);
$incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card p-4">

    <h3 class="mb-4">Incidencias Asignadas</h3>

    <?php if (empty($incidencias)): ?>
        <div class="alert alert-info">
            No tienes incidencias asignadas por el momento.
        </div>
    <?php else: ?>

    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Obra</th>
                    <th>Descripción</th>
                    <th>Evidencias</th>
                    <th>Estado</th>
                    <th style="width:160px;">Acción</th>
                </tr>
            </thead>

            <tbody>
            <?php foreach ($incidencias as $i): ?>

                <?php
                $ev = $pdo->prepare("SELECT * FROM evidencias WHERE incidencia_id = ?");
                $ev->execute([$i['id']]);
                $fotos = $ev->fetchAll(PDO::FETCH_ASSOC);

                $estado = strtolower($i['estado']);
                $badge = "secondary";
                $label = ucfirst($estado);

                if ($estado === "registrada")        $badge = "warning";
                if ($estado === "asignada")          $badge = "info";
                if ($estado === "solucionada" || $estado === "solucion_reportada") {
                    $badge = "success";
                    $label = "Solución Reportada";
                }
                if ($estado === "cerrada")           $badge = "dark";
                ?>

                <tr>

                    <td><?= $i['id'] ?></td>

                    <td><?= $i['obra'] ?></td>

                    <td><?= nl2br($i['descripcion']) ?></td>

                    <td>
                        <?php if (empty($fotos)): ?>
                            <span class="text-muted">Sin fotos</span>
                        <?php else: ?>
                            <?php foreach ($fotos as $f): ?>
                                <img src="/sirio/evidencias/<?= $f['ruta'] ?>"
                                     class="img-thumbnail"
                                     style="width:70px; cursor:pointer;"
                                     data-bs-toggle="modal"
                                     data-bs-target="#modalFoto"
                                     data-img="/sirio/evidencias/<?= $f['ruta'] ?>">
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>

                    <td>
                        <span class="badge bg-<?= $badge ?> px-3 py-2"><?= $label ?></span>
                    </td>

                    <td>
                        <?php if (
                            $estado === "solucionada" ||
                            $estado === "solucion_reportada" ||
                            $estado === "cerrada"
                        ): ?>

                            <span class="text-muted small">✔ Solución reportada</span>

                        <?php else: ?>

                            <a href="/sirio/soporte/reportar_solucion.php?id=<?= $i['id'] ?>"
                               class="btn btn-sm btn-outline-primary">
                                Reportar solución
                            </a>

                        <?php endif; ?>
                    </td>

                </tr>

            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php endif; ?>

    <div class="text-end mt-3">
        <a href="/sirio/soporte/panel.php" class="btn btn-outline-dark px-4">Volver</a>
    </div>

</div>



<div class="modal fade" id="modalFoto" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Vista de Evidencia</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img id="imagenGrande" src="" 
             class="img-fluid rounded shadow"
             style="max-height:80vh;">
      </div>

    </div>
  </div>
</div>

<script>
const modalFoto = document.getElementById('modalFoto');
modalFoto.addEventListener('show.bs.modal', event => {
    const thumb = event.relatedTarget;      
    const ruta = thumb.getAttribute('data-img'); 
    document.getElementById('imagenGrande').src = ruta;
});
</script>

<?php include __DIR__ . '/../footer.php'; ?>
