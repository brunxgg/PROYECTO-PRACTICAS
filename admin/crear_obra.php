<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(1);

$titulo = "Crear Obra";
include __DIR__ . '/../header.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);

    $stmt = $pdo->prepare("
        INSERT INTO obras (nombre)
        VALUES (?)
    ");
    $stmt->execute([$nombre]);

    $mensaje = "Obra creada correctamente.";
}
?>

<div class="card p-4">

    <h3 class="mb-4">Crear Obra</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nombre de la Obra</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <button class="btn btn-primary px-4">Crear Obra</button>

    </form>

    <div class="mt-4">
        <a href="/sirio/admin/panel.php" class="btn btn-outline-dark px-4">Volver</a>
    </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
