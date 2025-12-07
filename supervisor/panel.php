<?php
session_start();
require_once __DIR__ . "/../config.php";
require_once __DIR__ . "/../funciones.php";

requiere_rol(2); 

$titulo = "Panel del Supervisor";
include __DIR__ . "/../header.php"; 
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

.card-box {
    background: #e3e3e3;
    border: 1px solid #bababa;
    border-radius: 10px;
    padding: 20px;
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
    <h5>Supervisor</h5>

    <a href="/sirio/supervisor/crear_incidencia.php">📝 Crear Incidencia</a>
    <a href="/sirio/supervisor/mis_incidencias.php">📋 Mis Incidencias</a>

    <hr>
    <a href="/sirio/logout.php" class="btn btn-danger w-100 mt-2">Cerrar sesión</a>
</div>

<div class="main-content">
    <div class="card-box">

        <?php
        $usuario_id = $_SESSION['usuario_id']
            ?? $_SESSION['user_id']
            ?? $_SESSION['id']
            ?? ($_SESSION['usuario']['id'] ?? null);

        if ($usuario_id) {
            $stmt = $pdo->prepare("
                SELECT i.id, i.tipo, i.prioridad, i.estado, o.nombre AS obra
                FROM incidencias i
                INNER JOIN obras o ON i.obra_id = o.id
                WHERE i.registrado_por = ?
                  AND i.estado IN ('Registrada','Asignada')
                ORDER BY i.fecha_registro DESC
            ");
            $stmt->execute([$usuario_id]);
            $incidencias = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $incidencias = [];
        }
        ?>

        <?php if (!empty($incidencias)): ?>
            <div class="alert alert-warning">
                <h5>⚠️ Incidencias pendientes de solución</h5>
                <ul>
                    <?php foreach ($incidencias as $inc): ?>
                        <li>
                            <strong>#<?= $inc['id'] ?></strong> -
                            <?= htmlspecialchars($inc['tipo']) ?> |
                            Obra: <strong><?= $inc['obra'] ?></strong> |
                            Prioridad: <strong><?= $inc['prioridad'] ?></strong> |
                            Estado: <strong><?= $inc['estado'] ?></strong>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="alert alert-success">
                ✔ No tienes incidencias pendientes.
            </div>
        <?php endif; ?>

       
    </div>
</div>

<?php include __DIR__ . "/../footer.php"; ?>
