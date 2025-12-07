<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(1); 

$titulo = "Panel del Administrador";
include __DIR__ . "/../header.php";

$totalIncidencias = $pdo->query("SELECT COUNT(*) FROM incidencias")->fetchColumn();
$pendientes       = $pdo->query("SELECT COUNT(*) FROM incidencias WHERE estado = 'Registrada'")->fetchColumn();
$asignadas        = $pdo->query("SELECT COUNT(*) FROM incidencias WHERE estado = 'Asignada'")->fetchColumn();
$cerradas         = $pdo->query("SELECT COUNT(*) FROM incidencias WHERE estado = 'Cerrada'")->fetchColumn();

$stmt = $pdo->query("
    SELECT i.*, o.nombre AS obra, u.nombre AS creador
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    JOIN usuarios u ON u.id = i.registrado_por
    ORDER BY i.id DESC
    LIMIT 10
");
$recientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .sidebar {
        width: 240px;
        height: calc(100vh - 60px);
        background: #4a4a4a;
        padding: 20px;
        position: fixed;
        top: 60px;
        left: 0;
        overflow-y: auto;
        border-right: 1px solid #2e2e2e;
        color: white;
    }

    .sidebar a {
        display: block;
        padding: 10px;
        background: #5a5a5a;
        margin-bottom: 8px;
        border-radius: 6px;
        color: white;
        text-decoration: none;
        border: 1px solid #3d3d3d;
    }

    .sidebar a:hover {
        background: #6a6a6a;
    }

    .dashboard-box {
        margin-left: 260px;
        padding: 20px;
    }

    .card {
        display: inline-block;
        width: 220px;
        padding: 15px;
        background: #e3e3e3;
        border-radius: 8px;
        margin-right: 20px;
        text-align: center;
        border: 1px solid #b1b1b1;
    }

    .recent-container {
        margin-top: 20px;
        background: #f8f8f8;
        padding: 20px;
        border-radius: 10px;
        border: 1px solid #ddd;
    }
</style>

<div class="sidebar">
    <h4>Administrador</h4>
    <a href="/sirio/admin/asignar_incidencias.php">Asignar Incidencias</a>
    <a href="/sirio/admin/listar_incidencias.php">Listar Incidencias</a>
    <a href="/sirio/admin/ver_incidencias.php">Ver Incidencias</a>

    <hr>

    <h6>Gestión</h6>
    <a href="/sirio/admin/crear_usuario.php">Crear Usuario</a>
    <a href="/sirio/admin/crear_obra.php">Crear Obra</a>

    <hr>

    <h6>Reportes</h6>
    <a href="/sirio/admin/reportes.php">Generar Reportes</a>

    <hr>

    <a href="/sirio/logout.php" class="btn btn-danger w-100">Cerrar sesión</a>
</div>

<div class="dashboard-box">
    <h2>Panel del Administrador</h2>

    <div class="card">
        <h3><?= $totalIncidencias ?></h3>
        <p>Total Incidencias</p>
    </div>

    <div class="card">
        <h3><?= $pendientes ?></h3>
        <p>Pendientes</p>
    </div>

    <div class="card">
        <h3><?= $asignadas ?></h3>
        <p>Asignadas</p>
    </div>

    <div class="card">
        <h3><?= $cerradas ?></h3>
        <p>Cerradas</p>
    </div>

    <div class="recent-container">
        <h3>Incidencias Recientes</h3>

        <?php foreach ($recientes as $r): ?>
            <div>
                <b>ID:</b> <?= $r['id'] ?> |
                <b>Obra:</b> <?= $r['obra'] ?> |
                <b>Estado:</b> <?= $r['estado'] ?> |
                <b>Fecha:</b> <?= $r['fecha_registro'] ?>
                <br>
                <small><i><?= $r['descripcion'] ?></i></small>
                <hr>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
