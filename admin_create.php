<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: Index.php");
    exit();
}

$error = "";

if (isset($_POST['crear'])) {
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    if ($usuario === "" || $email === "" || $password === "") {
        $error = "⚠️ Todos los campos son obligatorios.";
    } else {
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, email, password, rol) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $usuario, $email, $password, $rol);
        if ($stmt->execute()) {
            header("Location: admin_panel.php");
            exit();
        } else {
            $error = "❌ Error al crear usuario: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>➕ Crear nuevo usuario</h3>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-3">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="text" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Rol:</label>
            <select name="rol" class="form-select">
                <option value="cliente">Cliente</option>
                <option value="admin">Administrador</option>
            </select>
        </div>
        <button type="submit" name="crear" class="btn btn-success">Guardar</button>
        <a href="admin_panel.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
