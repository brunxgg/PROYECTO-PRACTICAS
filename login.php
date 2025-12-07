<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/funciones.php';

$mensaje = "";

if (isset($_SESSION['usuario'])) {
    switch ($_SESSION['usuario']['rol_id']) {
        case 1: header("Location: admin/panel.php"); exit;
        case 2: header("Location: supervisor/panel.php"); exit;
        case 3: header("Location: soporte/panel.php"); exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    $stmt = $pdo->prepare("
        SELECT u.*, r.nombre AS rol_nombre
        FROM usuarios u
        JOIN roles r ON u.rol_id = r.id
        WHERE u.email = ?
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && $password === $user['password']) {

        $_SESSION['usuario'] = [
            'id'         => $user['id'],
            'nombre'     => $user['nombre'],
            'rol_id'     => $user['rol_id'],
            'rol_nombre' => $user['rol_nombre']
        ];

        switch ($user['rol_id']) {
            case 1: header("Location: admin/panel.php"); exit;
            case 2: header("Location: supervisor/panel.php"); exit;
            case 3: header("Location: soporte/panel.php"); exit;
            default:
                $mensaje = "Rol inválido, contacte al administrador.";
        }
    } else {
        $mensaje = "Credenciales incorrectas.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>SIRIO - Login</title>
<style>
    body {
        font-family: Arial;
        background: #f2f2f2;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .login-box {
        background: #fff;
        padding: 25px;
        border-radius: 8px;
        width: 360px;
        box-shadow: 0 0 10px rgba(0,0,0,0.15);
    }

    input {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        margin-bottom: 18px;
    }

    button {
        width: 100%;
        padding: 10px;
        background: #0077cc;
        color: #fff;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        font-size: 16px;
    }

    button:hover {
        background: #005fa3;
    }

    .msg {
        color: red;
        margin-bottom: 10px;
    }
</style>
</head>
<body>

<div class="login-box">
    <h2 style="text-align:center;">Iniciar Sesión</h2>

    <?php if ($mensaje): ?>
        <div class="msg"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>

    <form method="post" action="login.php">
        
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Contraseña:</label>
        <input type="password" name="password" required>

        <button type="submit">Ingresar</button>
    </form>
</div>

</body>
</html>
