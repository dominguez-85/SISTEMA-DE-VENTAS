<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "UPDATE productos SET stock = stock + 1 WHERE id = $id";
    if ($conexion->query($sql) === TRUE) {
        header("Location: productos.php");
        exit();
    } else {
        echo "Error al aumentar stock: " . $conexion->error;
    }
} else {
    echo "ID no especificado";
}
?>
