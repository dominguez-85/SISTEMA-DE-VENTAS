<?php
include("conexion.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Evitar que stock sea negativo
    $sql = "UPDATE productos SET stock = CASE WHEN stock > 0 THEN stock - 1 ELSE 0 END WHERE id = $id";
    if ($conexion->query($sql) === TRUE) {
        header("Location: productos.php");
        exit();
    } else {
        echo "Error al disminuir stock: " . $conexion->error;
    }
} else {
    echo "ID no especificado";
}
?>
