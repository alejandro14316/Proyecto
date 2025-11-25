<?php
require 'conexion.php';
session_start();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "DELETE FROM citas WHERE idcita=$id";
    mysqli_query($conn, $query);
}
header("Location: crud_citas.php");
exit();
?>
