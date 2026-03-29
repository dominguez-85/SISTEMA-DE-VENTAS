<?php
include("conexion.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    $stmt = $conexion->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $stmt->close();
        header("Location: clientes.php?msg=eliminado");
        exit();
    } else {
        die("Error al eliminar: " . $stmt->error);
    }
} else {
    die("ID inválido.");
}
?>
