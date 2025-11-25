<?php
require 'conexion.php';
session_start();

// Verifica si se pasa un ID válido
if (!isset($_GET['id'])) {
    header("Location: crud_citas.php");
    exit();
}

$id = $_GET['id'];

// Traer la cita actual
$query = "SELECT * FROM citas WHERE idcita = $id";
$resultado = mysqli_query($conn, $query);
$cita = mysqli_fetch_assoc($resultado);

// Si no se encuentra la cita, redirigir
if (!$cita) {
    header("Location: crud_citas.php");
    exit();
}

// Traer listas para los selects
$usuarios = mysqli_query($conn, "SELECT id, usuario FROM usuarios");
$barberos = mysqli_query($conn, "SELECT idbarbero, nombre FROM barberos");
$cortes = mysqli_query($conn, "SELECT idcorte, nombrecorte FROM cortes");

// Procesar formulario al enviar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idusuario = $_POST['idusuario'];
    $idbarbero = $_POST['idbarbero'];
    $idcorte = $_POST['idcorte'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $update = "UPDATE citas 
               SET idusuario='$idusuario', idbarbero='$idbarbero', idcorte='$idcorte', fecha='$fecha', hora='$hora'
               WHERE idcita=$id";
    mysqli_query($conn, $update);

    header("Location: crud_citas.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>✏️ Editar Cita</h2>
    <form method="POST">
        <div class="mb-3">
            <label>Usuario</label>
            <select name="idusuario" class="form-control" required>
                <?php while ($u = mysqli_fetch_assoc($usuarios)): ?>
                    <option value="<?php echo $u['id']; ?>" 
                        <?php echo ($u['id'] == $cita['idusuario']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($u['usuario']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Barbero</label>
            <select name="idbarbero" class="form-control" required>
                <?php while ($b = mysqli_fetch_assoc($barberos)): ?>
                    <option value="<?php echo $b['idbarbero']; ?>" 
                        <?php echo ($b['idbarbero'] == $cita['idbarbero']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($b['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Corte / Servicio</label>
            <select name="idcorte" class="form-control" required>
                <?php while ($c = mysqli_fetch_assoc($cortes)): ?>
                    <option value="<?php echo $c['idcorte']; ?>" 
                        <?php echo ($c['idcorte'] == $cita['idcorte']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['nombrecorte']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="mb-3">
            <label>Fecha</label>
            <input type="date" name="fecha" value="<?php echo $cita['fecha']; ?>" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Hora</label>
            <input type="text" name="hora" value="<?php echo $cita['hora']; ?>" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar Cambios</button>
        <a href="crud_citas.php" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
</body>
</html>
