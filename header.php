<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$titulo = $titulo ?? "SIRIO – Sistema de Incidencias";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $titulo ?></title>

    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet">
    
    <style>
        body {
            background-color: #ffffff; 
            color: #333;
        }

        .navbar {
            background-color: #e0e0e0; 
            border-bottom: 1px solid #c6c6c6;
        }

        .navbar-brand {
            color: #333 !important;
            font-weight: 600;
        }

        .navbar span {
            color: #555 !important;
            font-weight: 500;
        }

        .container-box {
            max-width: 900px;
            margin: 40px auto;
        }

        .card {
            background-color: #fafafa;
            border: 1px solid #dcdcdc;
            border-radius: 12px;
        }

        .list-group-item {
            background: #fff;
            border: 1px solid #e0e0e0;
        }

        .list-group-item a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .list-group-item a:hover {
            color: #000;
        }

        .btn-danger {
            background-color: #b33a3a;
            border-color: #b33a3a;
        }

        .btn-danger:hover {
            background-color: #992f2f;
        }
    </style>

</head>
<body>

<nav class="navbar px-4 d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="/sirio">SIRIO – Sistema de Incidencias</a>

    <span>
        <?= $_SESSION['usuario']['nombre'] ?? "Invitado" ?>
    </span>
</nav>

<div class="container container-box">
