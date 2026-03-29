<?php
include("conexion.php");

// Verificar si llega el ID del producto
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Eliminar producto por ID
    $sql = "DELETE FROM productos WHERE id = $id";
    if ($conexion->query($sql) === TRUE) {
        // Redirigir de vuelta a la lista de productos
        header("Location: productos.php?msg=eliminado");
        exit();
    } else {
        echo "Error al eliminar producto: " . $conexion->error;
    }
} else {
    echo "ID de producto no proporcionado.";
}
?>
