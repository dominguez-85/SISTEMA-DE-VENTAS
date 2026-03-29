<?php
include "conexion.php";

if (!isset($_GET['id'])) {
    die("⚠ ID no especificado.");
}

$id = intval($_GET['id']);
$sql = "DELETE FROM personas WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: personas.php?msg=eliminado");
    exit;
} else {
    echo "❌ Error al eliminar: " . $stmt->error;
}
?>
