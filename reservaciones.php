<?php
// =============================
// 1️⃣ CONEXIÓN A LA BASE DE DATOS
// =============================
$servername = "localhost";
$username = "root"; 
$password = "";     
$database = "barberia";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) {
    die("Error en la conexión: " . $conn->connect_error);
}

session_start();

// =============================
// 2️⃣ PROCESAR FORMULARIO (INSERTAR CITA)
// =============================
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idusuario = $_SESSION['id_usuario'];
    $idbarbero = $_POST['idbarbero'];
    $idcorte = $_POST['idcorte'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $sql = "INSERT INTO citas (idusuario, idbarbero, idcorte, fecha, hora)
            VALUES ('$idusuario', '$idbarbero', '$idcorte', '$fecha', '$hora')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('✅ Cita registrada correctamente'); window.location='reservaciones.php';</script>";
        exit;
    } else {
        echo "<script>alert('❌ Error al registrar la cita: " . $conn->error . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservaciones | Barbería</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Oswald:wght@500;700&family=Roboto:wght@400;700&display=swap');

        :root {
            --color-fondo: #f4f4f4;
            --color-principal: #333333;
            --color-acento: #A52A2A;
            --color-texto-claro: #ffffff;
            --color-sombra: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Roboto', sans-serif;
            background-color: var(--color-fondo);
            color: var(--color-principal);
            margin: 0;
            padding: 0;
        }

        /* NAVBAR ORIGINAL */
        .navbar {
            width: 100%;
            background-color: var(--color-acento);
            padding: 15px;
            display: flex;
            justify-content: center;
            gap: 15px;
            box-shadow: 0 4px 10px var(--color-sombra);
        }

        .navbar a {
            background-color: #222;
            padding: 10px 18px;
            text-decoration: none;
            color: white;
            border-radius: 5px;
            font-family: 'Oswald', sans-serif;
        }

        header {
            text-align: center;
            margin-top: 30px;
            margin-bottom: 10px;
        }

        h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 2.5em;
            border-bottom: 3px solid var(--color-acento);
            display: inline-block;
            padding-bottom: 5px;
        }

        form {
            background-color: var(--color-texto-claro);
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 10px 25px var(--color-sombra);
            width: 100%;
            max-width: 420px;
            margin: auto;
            margin-top: 20px;
        }

        .input-group {
            margin-bottom: 20px;
        }

        label { font-weight: 700; margin-bottom: 5px; display: block; }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background-color: #fafafa;
        }

        #btnform {
            background-color: var(--color-acento);
            border: none;
            padding: 15px;
            color: white;
            width: 100%;
            border-radius: 4px;
            font-size: 1.2em;
            font-family: 'Oswald', sans-serif;
            cursor: pointer;
        }

        footer {
            text-align: center;
            margin-top: 40px;
            color: #666;
        }
    </style>
</head>
<body>

<!-- NAVBAR ORIGINAL -->
<?php if (isset($_SESSION['usuario'])): ?>
    <div class="navbar">
<a href="ver_citas.php">📅 Ver mis citas</a>

        <?php if ($_SESSION['rol'] === 'admin'): ?>
            <a href="admin_panel.php">🔙 Volver al Panel</a>
        <?php endif; ?>

        <a href="logout.php">🔓 Cerrar sesión</a>

    </div>
<?php endif; ?>

<header>
    <h1>RESERVA TU CITA</h1>
</header>

<form action="reservaciones.php" method="POST">

    <div class="input-group">
        <label>Barbero de Elección</label>
        <select name="idbarbero" required>
            <option disabled selected>-- Selecciona un barbero --</option>
            <?php
            $sql = "SELECT idbarbero, nombre FROM barberos";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['idbarbero']}'>{$row['nombre']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="input-group">
        <label>Servicio / Corte</label>
        <select name="idcorte" required>
            <option disabled selected>-- Selecciona un servicio --</option>
            <?php
            $sql = "SELECT idcorte, nombrecorte FROM cortes";
            $result = $conn->query($sql);
            while ($row = $result->fetch_assoc()) {
                echo "<option value='{$row['idcorte']}'>{$row['nombrecorte']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="input-group">
        <label>Fecha</label>
        <input type="date" name="fecha" required>
    </div>

    <div class="input-group">
        <label>Hora</label>
        <input type="time" name="hora" min="09:00" max="19:00" required>
        <small>Horario: 09:00 AM - 07:00 PM</small>
    </div>

    <!-- Valor fijo (como antes lo tenías) -->
    <input type="hidden" name="idusuario" value="2">

    <button id="btnform">Agendar Cita</button>
</form>

<footer>© 2025 Barbería - Sistema de Reservas</footer>

</body>
</html>
