<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: Index.php");
    exit();
}

$id = intval($_GET['id'] ?? 0);
$result = mysqli_query($conn, "SELECT * FROM usuarios WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: admin_panel.php");
    exit();
}

if (isset($_POST['editar'])) {
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $rol = $_POST['rol'];

    $stmt = $conn->prepare("UPDATE usuarios SET usuario=?, email=?, password=?, rol=? WHERE id=?");
    $stmt->bind_param("ssssi", $usuario, $email, $password, $rol, $id);
    $stmt->execute();

    header("Location: admin_panel.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
    <h3>✏️ Editar usuario #<?php echo $id; ?></h3>
    <form method="POST">
        <div class="mb-3">
            <label>Usuario:</label>
            <input type="text" name="usuario" class="form-control" value="<?php echo htmlspecialchars($user['usuario']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Email:</label>
            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Contraseña:</label>
            <input type="text" name="password" class="form-control" value="<?php echo htmlspecialchars($user['password']); ?>" required>
        </div>
        <div class="mb-3">
            <label>Rol:</label>
            <select name="rol" class="form-select">
                <option value="cliente" <?php if ($user['rol'] == 'cliente') echo 'selected'; ?>>Cliente</option>
                <option value="admin" <?php if ($user['rol'] == 'admin') echo 'selected'; ?>>Administrador</option>
            </select>
        </div>
        <button type="submit" name="editar" class="btn btn-primary">Guardar cambios</button>
        <a href="admin_panel.php" class="btn btn-secondary">Volver</a>
    </form>
</body>
</html>
