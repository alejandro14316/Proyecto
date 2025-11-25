<?php
session_start();
require 'conexion.php';

$error = "";
$success = "";

if (isset($_POST['registrar'])) {
    $usuario = trim($_POST['usuario']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($usuario === "" || $email === "" || $password === "") {
        $error = "⚠️ Todos los campos son obligatorios.";
    } else {

        // Verificar si el usuario ya existe
        $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ? OR email = ?");
        $stmt->bind_param("ss", $usuario, $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $error = "❌ El usuario o el correo ya están registrados.";
        } else {

            $rol = "cliente"; // valor por defecto

            $stmt = $conn->prepare("INSERT INTO usuarios (usuario, email, password, rol) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $usuario, $email, $password, $rol);

            if ($stmt->execute()) {
                $success = "✅ Registro exitoso. Ahora puedes iniciar sesión.";
            } else {
                $error = "❌ Error al registrarse: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de usuario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

    <div class="container" style="max-width: 500px;">
        <h3 class="text-center mb-4">📝 Crear cuenta</h3>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error; ?></div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success; ?></div>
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
                <input type="password" name="password" class="form-control" required>
            </div>

            <button type="submit" name="registrar" class="btn btn-success w-100">Registrarse</button>

            <a href="Index.php" class="btn btn-secondary w-100 mt-3">Volver al Login</a>
        </form>
    </div>
</body>
</html>
