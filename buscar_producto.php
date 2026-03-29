<?php
// buscar_producto.php
include("conexion.php");
header('Content-Type: application/json; charset=utf-8');

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

if ($q === '') {
    echo json_encode(['ok' => false, 'msg' => 'Consulta vacía']);
    exit;
}

// Preparar búsqueda: primero por código exacto, luego por descripción LIKE
// Primero intentamos por código de barras exacto
$stmt = $conexion->prepare("SELECT id, codigo_barras, descripcion, precio_venta, stock FROM productos WHERE codigo_barras = ? LIMIT 1");
$stmt->bind_param("s", $q);
$stmt->execute();
$res = $stmt->get_result();

if ($res && $res->num_rows > 0) {
    $row = $res->fetch_assoc();
    echo json_encode(['ok' => true, 'producto' => $row]);
    exit;
}
$stmt->close();

// Si no encontró por código, buscar por descripción (LIKE)
$like = "%" . $q . "%";
$stmt2 = $conexion->prepare("SELECT id, codigo_barras, descripcion, precio_venta, stock FROM productos WHERE descripcion LIKE ? LIMIT 1");
$stmt2->bind_param("s", $like);
$stmt2->execute();
$res2 = $stmt2->get_result();

if ($res2 && $res2->num_rows > 0) {
    $row = $res2->fetch_assoc();
    echo json_encode(['ok' => true, 'producto' => $row]);
    exit;
}
$stmt2->close();

echo json_encode(['ok' => false, 'msg' => 'Producto no encontrado']);
exit;
?>
