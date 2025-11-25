<?php
session_start();

// Conexión
$conn = new mysqli("localhost", "root", "", "barberia");
if ($conn->connect_error) {
    die("Error DB: " . $conn->connect_error);
}

if (!isset($_SESSION['usuario'])) {
    die("Acceso no autorizado");
}

$esAdmin = ($_SESSION['rol'] === 'admin');
$id_usuario = $_SESSION['id_usuario'];

// Query para admin o cliente
if ($esAdmin) {
    $sql = "
        SELECT c.idcita, c.fecha, c.hora, b.nombre AS barbero, co.nombrecorte AS corte, u.usuario
        FROM citas c
        INNER JOIN barberos b ON c.idbarbero = b.idbarbero
        INNER JOIN cortes co ON c.idcorte = co.idcorte
        INNER JOIN usuarios u ON c.idusuario = u.id
        ORDER BY c.fecha ASC, c.hora ASC
    ";
} else {
    $sql = "
        SELECT c.idcita, c.fecha, c.hora, b.nombre AS barbero, co.nombrecorte AS corte, u.usuario
        FROM citas c
        INNER JOIN barberos b ON c.idbarbero = b.idbarbero
        INNER JOIN cortes co ON c.idcorte = co.idcorte
        INNER JOIN usuarios u ON c.idusuario = u.id
        WHERE c.idusuario = $id_usuario
        ORDER BY c.fecha ASC, c.hora ASC
    ";
}

$result = $conn->query($sql);
$citas = [];
$avisos = [];

$hoy = new DateTime();

// Analizar cada cita
while ($row = $result->fetch_assoc()) {
    $fechaCita = new DateTime($row['fecha']);
    $diferencia = (int)$hoy->diff($fechaCita)->format("%r%a"); // diferencia en días

    // Si la cita es hoy, mañana o pasado mañana
    if ($diferencia >= 0 && $diferencia <= 2) {
        $avisos[] = "⚠️ Tienes una cita próxima el día: <b>{$row['fecha']}</b> a las <b>{$row['hora']}</b>.";
        $row['proxima'] = true;
    } else {
        $row['proxima'] = false;
    }

    $citas[] = $row;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Citas Programadas</title>

    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
            margin: 0;
        }

        .navbar {
            width: 100%;
            background-color: #A52A2A;
            padding: 12px;
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .navbar a {
            background-color: #222;
            padding: 8px 15px;
            text-decoration: none;
            color: white;
            border-radius: 4px;
        }

        .contenedor {
            max-width: 900px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #A52A2A;
            color: white;
            text-align: left;
        }

        .proxima {
            background-color: #ffeed2 !important;
        }

        .alerta {
            padding: 15px;
            background: #fff3cd;
            border-left: 5px solid #ffcc00;
            margin-bottom: 20px;
            border-radius: 5px;
            font-size: 1.1em;
        }
    </style>
</head>
<body>

<div class="navbar">
    <?php if ($esAdmin): ?>
        <a href="admin_panel.php">🔙 Panel Admin</a>
    <?php endif; ?>
    <a href="reservaciones.php">📅 Reservar Cita</a>
    <a href="logout.php">🔓 Cerrar sesión</a>
</div>

<div class="contenedor">
    <h2>📋 Citas Programadas</h2>

    <!-- Alertas de citas próximas -->
    <?php if (!empty($avisos)): ?>
        <?php foreach ($avisos as $msg): ?>
            <div class="alerta"><?= $msg ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <table>
        <tr>
            <th>Cliente</th>
            <th>Barbero</th>
            <th>Servicio</th>
            <th>Fecha</th>
            <th>Hora</th>
        </tr>

        <?php foreach ($citas as $c): ?>
        <tr class="<?= $c['proxima'] ? 'proxima' : '' ?>">
            <td><?= $c['usuario'] ?></td>
            <td><?= $c['barbero'] ?></td>
            <td><?= $c['corte'] ?></td>
            <td><?= $c['fecha'] ?></td>
            <td><?= $c['hora'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
