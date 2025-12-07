<?php
session_start();
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../funciones.php';

requiere_rol(1);

$titulo = "Crear Usuario";
include __DIR__ . '/../header.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol = intval($_POST['rol']);

    $stmt = $pdo->prepare("
        INSERT INTO usuarios (nombre, email, password, rol_id)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$nombre, $email, $password, $rol]);

    $mensaje = "Usuario creado correctamente.";
}
?>

<div class="card p-4">

    <h3 class="mb-4">Crear Usuario</h3>

    <?php if ($mensaje): ?>
        <div class="alert alert-success"><?= $mensaje ?></div>
    <?php endif; ?>

    <form method="post">

        <div class="mb-3">
            <label class="form-label">Nombre completo</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Correo</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Contraseña</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Rol</label>
            <select name="rol" class="form-select" required>
                <option value="1">Administrador</option>
                <option value="2">Supervisor</option>
                <option value="3">Soporte Técnico</option>
            </select>
        </div>

        <button class="btn btn-primary px-4">Crear Usuario</button>

    </form>

    <div class="mt-4">
        <a href="/sirio/admin/panel.php" class="btn btn-outline-dark px-4">Volver</a>
    </div>

</div>

<?php include __DIR__ . '/../footer.php'; ?>
