<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(1); 

$titulo = "Asignar Incidencia";
include __DIR__ . '/../header.php';

$id = intval($_GET['id'] ?? 0);

if ($id === 0) {

    $pendientes = $pdo->query("
        SELECT i.id, i.descripcion, o.nombre AS obra
        FROM incidencias i
        JOIN obras o ON o.id = i.obra_id
        WHERE i.estado = 'Registrada'
        ORDER BY i.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <div class="card p-4">

        <h3 class="mb-3">Incidencias pendientes por asignar</h3>

        <?php if (empty($pendientes)): ?>
            <div class="alert alert-info">
                No hay incidencias disponibles para asignar.
            </div>
        <?php else: ?>

            <ul class="list-group">
                <?php foreach ($pendientes as $p): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <b><?= $p["obra"] ?></b><br>
                            <?= $p["descripcion"] ?>
                        </div>

                        <a href="asignar_incidencias.php?id=<?= $p["id"] ?>" 
                           class="btn btn-sm btn-primary px-3">
                            Asignar
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

        <?php endif; ?>

        <div class="mt-4">
            <a href="/sirio/admin/panel.php" class="btn btn-outline-dark px-4">
                ← Regresar al Panel
            </a>
        </div>

    </div>

    <?php
    include __DIR__ . '/../footer.php';
    exit;
}



$stmt = $pdo->prepare("
    SELECT i.*, o.nombre AS obra
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    WHERE i.id = ?
");
$stmt->execute([$id]);
$incidencia = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$incidencia) {
    echo '<div class="alert alert-danger">La incidencia no existe o no es válida.</div>';
    echo '<a href="/sirio/admin/asignar_incidencias.php" class="btn btn-outline-dark">Regresar</a>';
    include __DIR__ . '/../footer.php';
    exit;
}

$soportes = $pdo->query("SELECT id, nombre FROM usuarios WHERE rol_id = 3")->fetchAll(PDO::FETCH_ASSOC);

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $soporte_id = intval($_POST['soporte_id']);

    $update = $pdo->prepare("
        UPDATE incidencias
        SET estado = 'Asignada',
            asignado_a = ?
        WHERE id = ?
    ");
    $update->execute([$soporte_id, $id]);

    registrar_log($id, $_SESSION['usuario']['id'], "Asignación", "Asignada al soporte $soporte_id");

    $mensaje = "Incidencia asignada correctamente.";
}
?>

<div class="card p-4">

    <h3 class="mb-3">Asignar Incidencia</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <p><b>ID:</b> <?= $incidencia['id'] ?></p>
    <p><b>Obra:</b> <?= $incidencia['obra'] ?></p>
    <p><b>Descripción:</b> <?= $incidencia['descripcion'] ?></p>

    <form method="post" class="mt-3">

        <label class="form-label">Asignar a soporte:</label>
        <select name="soporte_id" class="form-select" required>
            <?php foreach ($soportes as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit" class="btn btn-primary mt-3">
            Asignar
        </button>
    </form>

    <!-- BOTÓN REGRESAR -->
    <div class="mt-4">
        <a href="/sirio/admin/asignar_incidencias.php" class="btn btn-outline-dark px-4">
            ← Regresar
        </a>
    </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
