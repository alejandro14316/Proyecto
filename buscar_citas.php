<?php
require 'conexion.php';

$busqueda = "";
$filtroSQL = "";

if (isset($_GET['buscar']) && !empty(trim($_GET['buscar']))) {
    $busqueda = trim($_GET['buscar']);

    $filtroSQL = "
        WHERE usuarios.usuario LIKE '%$busqueda%'
        OR barberos.nombre LIKE '%$busqueda%'
        OR cortes.nombrecorte LIKE '%$busqueda%'
        OR citas.fecha LIKE '%$busqueda%'
        OR citas.hora LIKE '%$busqueda%'
    ";
}

$query = "
    SELECT 
        citas.idcita,
        usuarios.usuario AS nombre_usuario,
        barberos.nombre AS nombre_barbero,
        cortes.nombrecorte AS nombre_corte,
        citas.fecha,
        citas.hora
    FROM citas
    INNER JOIN usuarios ON citas.idusuario = usuarios.id
    INNER JOIN barberos ON citas.idbarbero = barberos.idbarbero
    INNER JOIN cortes ON citas.idcorte = cortes.idcorte
    $filtroSQL
    ORDER BY citas.idcita ASC
";

$resultado = mysqli_query($conn, $query);
?>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID Cita</th>
            <th>Usuario</th>
            <th>Barbero</th>
            <th>Corte</th>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

        <?php if (mysqli_num_rows($resultado) == 0): ?>
            <tr>
                <td colspan="7" class="text-center text-danger fw-bold">
                    No se encontraron resultados
                </td>
            </tr>
        <?php endif; ?>

        <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
        <tr>
            <td><?= $row['idcita']; ?></td>
            <td><?= htmlspecialchars($row['nombre_usuario']); ?></td>
            <td><?= htmlspecialchars($row['nombre_barbero']); ?></td>
            <td><?= htmlspecialchars($row['nombre_corte']); ?></td>
            <td><?= $row['fecha']; ?></td>
            <td><?= $row['hora']; ?></td>
            <td>
                <a href="citas_edit.php?id=<?= $row['idcita']; ?>" class="btn btn-primary btn-sm">Editar</a>
                <a href="citas_delete.php?id=<?= $row['idcita']; ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('¿Seguro que deseas eliminar esta cita?');">
                   Eliminar
                </a>
            </td>
        </tr>
        <?php endwhile; ?>

    </tbody>
</table>
