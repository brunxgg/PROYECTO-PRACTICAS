<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(3); 

$titulo = "Panel de Soporte";
include __DIR__ . "/../header.php";

$soporte_id = $_SESSION['usuario']['id'];

$stmt = $pdo->prepare("
    SELECT i.id, i.descripcion, i.estado, o.nombre AS obra
    FROM incidencias i
    JOIN obras o ON o.id = i.obra_id
    WHERE i.asignado_a = ?
    ORDER BY i.id DESC
");
$stmt->execute([$soporte_id]);
$incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    color: #ffffff;
}

.sidebar h5 {
    color: #ffffff;
    font-weight: 600;
    margin-bottom: 1rem;
}

.sidebar a {
    display: block;
    padding: 10px 12px;
    margin-bottom: 8px;
    background: #5a5a5a;
    border-radius: 6px;
    text-decoration: none;
    color: #ffffff;
    font-weight: 500;
    border: 1px solid #3d3d3d;
    transition: 0.2s;
}

.sidebar a:hover {
    background: #6a6a6a;
    border-color: #505050;
}

.main-content {
    margin-left: 260px;
    margin-top: 30px;
    color: #222;
}

.incidencias-box {
    background: #e3e3e3;
    border: 1px solid #bababa;
    border-radius: 10px;
    padding: 20px;
    max-height: 80vh;
    overflow-y: auto;
    color: #222;
}

.incid-item {
    padding: 12px;
    border: 1px solid #b1b1b1;
    background: #f7f7f7;
    border-radius: 6px;
    margin-bottom: 10px;
    transition: 0.2s;
    color: #111;
}

.incid-item:hover {
    background: #dcdcdc;
}

.alert-silver {
    background-color: #C0C0C0;
    color: #000;
    padding: 12px;
    border-radius: 6px;
}

.btn-danger {
    background-color: #b00000;
    border-color: #900000;
}

.btn-danger:hover {
    background-color: #8a0000;
    border-color: #6d0000;
}
</style>

<div class="sidebar">
    <h5>Soporte Técnico</h5>

    <a href="/sirio/soporte/incidencias_asignadas.php">Incidencias Asignadas</a>
    <a href="/sirio/soporte/incidencias_asignadas.php">Reportar Solución</a>

    <hr>
    <a href="/sirio/logout.php" class="btn btn-danger w-100 mt-2">Cerrar sesión</a>
</div>


<div class="main-content">

    <h3 class="mb-3">Panel del Soporte Técnico</h3>
    <p class="text-secondary">Resumen de incidencias asignadas</p>

    <div class="incidencias-box">
        <h4 class="mb-3">Incidencias Asignadas</h4>

        <?php if (empty($incidencias)): ?>
            <div class="alert-silver">
                No tienes incidencias asignadas por el momento.
            </div>
        <?php else: ?>
            <?php foreach ($incidencias as $i): ?>
                <div class="incid-item">
                    <strong>ID:</strong> <?= $i['id'] ?><br>
                    <strong>Obra:</strong> <?= $i['obra'] ?><br>
                    <strong>Descripción:</strong> <?= nl2br($i['descripcion']) ?><br>
                    <span class="badge bg-info mt-2"><?= $i['estado'] ?></span>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

</div>

<?php include __DIR__ . "/../footer.php"; ?>
