<?php
session_start();
require 'conexion.php';

// Verificar si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: Index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD de Citas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { margin-top: 40px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>📅 Gestión de Citas</h2>

        <div class="mb-3">
            <a href="admin_panel.php" class="btn btn-secondary">⬅ Volver al panel</a>
        </div>

        <!-- 🔍 BUSCADOR EN TIEMPO REAL -->
        <input 
            type="text" 
            id="buscador"
            class="form-control mb-3" 
            placeholder="Buscar usuario, barbero, corte, fecha o hora..."
            autocomplete="off"
        >

        <!-- TABLA QUE SE CARGA POR AJAX -->
        <div id="tablaResultados"></div>
    </div>

    <script>
        const buscador = document.getElementById("buscador");
        const tabla = document.getElementById("tablaResultados");

        // Cargar datos iniciales
        buscar("");

        // Evento: mientras se escribe
        buscador.addEventListener("keyup", function() {
            buscar(this.value);
        });

        // Función AJAX usando fetch()
        function buscar(texto) {
            fetch("buscar_citas.php?buscar=" + encodeURIComponent(texto))
                .then(response => response.text())
                .then(data => {
                    tabla.innerHTML = data;
                });
        }
    </script>

</body>
</html>
