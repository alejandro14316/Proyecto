<?php
require 'conexion.php';

$busqueda = "";
$filtroSQL = "";

if (!empty($_GET['buscar'])) {
    $busqueda = trim($_GET['buscar']);
    $filtroSQL = "WHERE usuario LIKE '%$busqueda%' 
                  OR email LIKE '%$busqueda%' 
                  OR rol LIKE '%$busqueda%'";
}

$query = "SELECT * FROM usuarios $filtroSQL ORDER BY id ASC";
$resultado = mysqli_query($conn, $query);
?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Email</th>
            <th>Contraseña</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <?php if (mysqli_num_rows($resultado) == 0): ?>
            <tr>
                <td colspan="6" class="text-center text-danger fw-bold">
                    No se encontraron resultados
                </td>
            </tr>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?= $row['id']; ?></td>
            <td><?= htmlspecialchars($row['usuario']); ?></td>
            <td><?= htmlspecialchars($row['email']); ?></td>
            <td><?= htmlspecialchars($row['password']); ?></td>
            <td><?= htmlspecialchars($row['rol']); ?></td>
            <td>
                <a href="admin_edit.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="admin_delete.php?id=<?= $row['id']; ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Seguro que deseas eliminar este usuario?');">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
