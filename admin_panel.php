<?php
session_start();
require 'conexion.php';

// Solo permite acceso a administradores
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: Index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Administración</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f2f2f2 !important;
            font-family: 'Roboto', sans-serif;
        }
        .card-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark" style="background:#2c2c2c;">
    <div class="container-fluid">

        <a class="navbar-brand fw-bold" href="#">
            💈 Barbería
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navBar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navBar">

            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="admin_panel.php">Panel Admin</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="crud_citas.php">Gestionar Citas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="reservaciones.php">Reservaciones</a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="navbar-text text-white me-3">
                        👤 <?php echo htmlspecialchars($_SESSION['usuario']); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="btn btn-danger btn-sm">Cerrar sesión</a>
                </li>
            </ul>

        </div>

    </div>
</nav>

<div class="container card-box">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>👑 Panel de Administración</h2>
    </div>

    <div class="mb-3">
        <a href="admin_create.php" class="btn btn-success">➕ Crear nuevo usuario</a>
        <a href="crud_citas.php" class="btn btn-warning">📅 Gestionar Citas</a>
        <a href="reservaciones.php" class="btn btn-info text-white">📌 Ir a Reservaciones</a>
    </div>

    <!-- BUSCADOR EN TIEMPO REAL -->
    <input type="text" id="buscador" class="form-control mb-3" placeholder="Buscar usuario, email o rol..." autocomplete="off">

    <!-- TABLA QUE CAMBIA AUTOMÁTICAMENTE -->
    <div id="tablaUsuarios"></div>
</div>

<script>
    const input = document.getElementById("buscador");
    const tabla = document.getElementById("tablaUsuarios");

    // Cargar todo al inicio
    buscar("");

    input.addEventListener("keyup", () => {
        buscar(input.value);
    });

    function buscar(texto) {
        fetch("buscar_usuarios.php?buscar=" + encodeURIComponent(texto))
            .then(response => response.text())
            .then(html => tabla.innerHTML = html);
    }
</script>

</body>
</html>
