<?php

function usuario_actual() {
    return $_SESSION['usuario'] ?? null;
}

function requiere_rol($roles) {
    if (!isset($_SESSION['usuario'])) {
        header("Location: /sirio/login.php");
        exit;
    }

    if (!is_array($roles)) {
        $roles = [$roles];
    }

    if (!in_array($_SESSION['usuario']['rol_id'], $roles)) {
        echo "<h3>Acceso denegado</h3>";
        echo "<a href='/sirio/index.php'>Regresar</a>";
        exit;
    }
}

function registrar_log($incidencia_id, $usuario_id, $accion, $detalle=null){
    global $pdo;
    $stmt = $pdo->prepare("
        INSERT INTO logs (incidencia_id, usuario_id, accion, detalle)
        VALUES (?,?,?,?)
    ");
    $stmt->execute([$incidencia_id, $usuario_id, $accion, $detalle]);
}

function e($txt){
    return htmlspecialchars($txt, ENT_QUOTES, 'UTF-8');
}
