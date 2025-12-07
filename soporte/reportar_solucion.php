<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(3); 

$titulo = "Reportar Solución";
include __DIR__ . '/../header.php';

$id = intval($_GET['id'] ?? 0);

$stmt = $pdo->prepare("
    SELECT i.*, o.nombre AS obra, u.nombre AS creador
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    JOIN usuarios u ON u.id = i.registrado_por
    WHERE i.id = ?
");
$stmt->execute([$id]);
$inc = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$inc) {
    echo "<div class='alert alert-danger'>Incidencia no encontrada.</div>";
    echo "<a href='/sirio/soporte/incidencias_asignadas.php' class='btn btn-outline-dark'>Volver</a>";
    include __DIR__ . '/../footer.php';
    exit;
}

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $detalle = trim($_POST['detalle']);
    $soporte_id = $_SESSION['usuario']['id'];

    $stmt = $pdo->prepare("
        UPDATE incidencias
        SET estado = 'Solucion_reportada',
            solucion = ?,
            fecha_resolucion = NOW()
        WHERE id = ?
    ");
    $stmt->execute([$detalle, $id]);

    if (!empty($_FILES['evidencia']['name'][0])) {

        $permitidos = ['jpg','jpeg','png','gif'];
        $dir = __DIR__ . '/../evidencias/';

        foreach ($_FILES['evidencia']['name'] as $i => $name) {
            if ($_FILES['evidencia']['error'][$i] === 0) {

                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($ext, $permitidos)) continue;

                $nuevo = "solucion_" . $id . "_" . uniqid() . "." . $ext;
                $destino = $dir . $nuevo;

                move_uploaded_file($_FILES['evidencia']['tmp_name'][$i], $destino);

                $stmt2 = $pdo->prepare("
                    INSERT INTO evidencias (incidencia_id, ruta, tipo, creado_at)
                    VALUES (?, ?, 'solucion', NOW())
                ");
                $stmt2->execute([$id, $nuevo]);
            }
        }
    }

    registrar_log($id, $soporte_id, "Solución reportada", $detalle);

    $mensaje = "Solución reportada correctamente.";
}
?>

<div class="card p-4">

    <h3 class="mb-4">Reportar Solución</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <p><b>ID:</b> <?= $inc['id'] ?></p>
    <p><b>Obra:</b> <?= $inc['obra'] ?></p>
    <p><b>Descripción:</b> <?= nl2br($inc['descripcion']) ?></p>

    <form method="post" enctype="multipart/form-data">

        <label class="form-label mt-3">Detalle de la solución:</label>
        <textarea name="detalle" rows="4" class="form-control" required></textarea>

        <label class="form-label mt-3">Fotos de solución (opcional):</label>
        <input type="file" name="evidencia[]" class="form-control" accept="image/*" multiple>

        <button class="btn btn-primary mt-4">Enviar solución</button>
    </form>

    <a href="/sirio/soporte/incidencias_asignadas.php" class="btn btn-outline-dark mt-4">
        Volver
    </a>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
