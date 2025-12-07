<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(2); 

$titulo = "Crear Incidencia";
include __DIR__ . '/../header.php';

$obras = $pdo->query("SELECT * FROM obras")->fetchAll(PDO::FETCH_ASSOC);

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $obra_id     = intval($_POST['obra_id']);
    $descripcion = trim($_POST['descripcion']);
    $usuario_id  = $_SESSION['usuario']['id'];

    $stmt = $pdo->prepare("
        INSERT INTO incidencias (registrado_por, obra_id, descripcion, estado, fecha_registro)
        VALUES (?, ?, ?, 'Registrada', NOW())
    ");
    $stmt->execute([$usuario_id, $obra_id, $descripcion]);

    $incidencia_id = $pdo->lastInsertId();

    if (!empty($_FILES['imagen']['name'][0])) {

        $permitidos = ['jpg', 'jpeg', 'png', 'gif'];
        $dir = __DIR__ . '/../evidencias/';

        foreach ($_FILES['imagen']['name'] as $i => $name) {

            if ($_FILES['imagen']['error'][$i] === 0) {

                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                if (!in_array($ext, $permitidos)) continue;

                $nuevoNombre = "incidencia_" . $incidencia_id . "_" . uniqid() . "." . $ext;
                $rutaFinal = $dir . $nuevoNombre;

                move_uploaded_file($_FILES['imagen']['tmp_name'][$i], $rutaFinal);

                $stmt = $pdo->prepare("
                    INSERT INTO evidencias (incidencia_id, ruta, tipo, creado_at)
                    VALUES (?, ?, 'incidencia', NOW())
                ");
                $stmt->execute([$incidencia_id, $nuevoNombre]);
            }
        }
    }

    $mensaje = "Incidencia creada exitosamente.";
}
?>

<div class="card p-4">

    <h3 class="mb-4">Crear Incidencia</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label class="form-label">Obra:</label>
        <select name="obra_id" class="form-select" required>
            <option value="">Seleccione una obra…</option>
            <?php foreach ($obras as $obra): ?>
                <option value="<?= $obra['id'] ?>"><?= $obra['nombre'] ?></option>
            <?php endforeach; ?>
        </select>

        <label class="form-label mt-3">Descripción:</label>
        <textarea name="descripcion" class="form-control" rows="4" required></textarea>

        <label class="form-label mt-3">Fotos (opcional):</label>
        <input type="file" name="imagen[]" class="form-control" accept="image/*" multiple>

        <button class="btn btn-primary mt-4">Crear Incidencia</button>

    </form>

    <a href="/sirio/supervisor/panel.php" class="btn btn-outline-dark mt-4">Volver</a>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
