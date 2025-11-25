<?php
include("conexion.php");
session_start();

$error = "";

if (isset($_POST["btningresar"])) {
    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['password']);

    if (empty($usuario) || empty($clave)) {
        $error = "⚠️ Todos los campos son obligatorios.";
    } else {
        if (!$conn) {
            $error = "❌ Error en la conexión con la base de datos.";
        } else {
            $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = ?");
            $stmt->bind_param("s", $usuario);
            $stmt->execute();
            $resultado = $stmt->get_result();

            if ($resultado && $resultado->num_rows > 0) {
                $row = $resultado->fetch_assoc();

                if ($clave === $row['password']) {
                    $_SESSION['usuario'] = $row['usuario'];
                    $_SESSION['rol'] = $row['rol'];
                    $_SESSION['id_usuario'] = $row['id'];

                    if ($row['rol'] === 'admin') {
                        header("Location: admin_panel.php");
                    } else {
                        header("Location: reservaciones.php");
                    }
                    exit();
                } else {
                    $error = "❌ Contraseña incorrecta.";
                }
            } else {
                $error = "❌ Usuario no encontrado.";
            }

            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Básico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex; justify-content: center; align-items: center;
            height: 100vh; margin: 0; background-color: #f4f4f4;
        }
        .login-container {
            background: white; padding: 25px; border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 340px;
        }
        h2 { text-align: center; margin-bottom: 20px; }
        button { background-color: #4CAF50; border: none; color: white; padding: 12px; width: 100%; border-radius: 4px; }
        button:hover { opacity: 0.9; }
        .register-btn {
            margin-top: 10px;
            background-color: #0d6efd !important;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger text-center">
                <?= $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label for="username" class="form-label">Usuario:</label>
                <input type="text" class="form-control" name="usuario" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Contraseña:</label>
                <input type="password" class="form-control" name="password" required>
            </div>

            <button type="submit" name="btningresar">Ingresar</button>

            <!-- Botón de registro -->
            <a href="registro.php" class="btn btn-primary register-btn">Registrarse</a>
        </form>
    </div>
</body>
</html>
