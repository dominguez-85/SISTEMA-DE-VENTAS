<?php
include("conexion.php");
header('Content-Type: application/json; charset=utf-8');

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo json_encode(["ok" => false, "msg" => "ID inválido"]);
    exit;
}

// 🔹 1️⃣ Resumen general del cliente
$sqlResumen = "
    SELECT 
        COUNT(DISTINCT v.id) AS total_ventas,
        COALESCE(SUM(d.subtotal), 0) AS monto_total
    FROM ventas v
    LEFT JOIN venta_detalle d ON v.id = d.venta_id
    WHERE v.cliente_id = ?
";

$stmt1 = $conexion->prepare($sqlResumen);
if (!$stmt1) {
    echo json_encode(["ok" => false, "msg" => "Error en consulta resumen"]);
    exit;
}
$stmt1->bind_param("i", $id);
$stmt1->execute();
$resumen = $stmt1->get_result()->fetch_assoc();
$stmt1->close();

if (!$resumen) {
    $resumen = ["total_ventas" => 0, "monto_total" => "0.00"];
}

// 🔹 2️⃣ Ventas individuales
$sqlVentas = "
    SELECT 
        v.id,
        v.fecha,
        v.tipo_pago,
        v.comprobante AS tipo_comprobante,
        COALESCE(SUM(d.subtotal), 0) AS total
    FROM ventas v
    LEFT JOIN venta_detalle d ON v.id = d.venta_id
    WHERE v.cliente_id = ?
    GROUP BY v.id
    ORDER BY v.fecha DESC
";

$stmt2 = $conexion->prepare($sqlVentas);
if (!$stmt2) {
    echo json_encode(["ok" => false, "msg" => "Error en consulta de ventas"]);
    exit;
}
$stmt2->bind_param("i", $id);
$stmt2->execute();
$result = $stmt2->get_result();

$ventas = [];
while ($fila = $result->fetch_assoc()) {
    $ventas[] = [
        "id" => $fila["id"],
        "fecha" => $fila["fecha"],
        "tipo_pago" => $fila["tipo_pago"],
        "tipo_comprobante" => $fila["tipo_comprobante"],
        "total" => number_format((float)$fila["total"], 2, '.', '')
    ];
}
$stmt2->close();

// 🔹 3️⃣ Enviar respuesta JSON
echo json_encode([
    "ok" => true,
    "resumen" => [
        "total_ventas" => intval($resumen["total_ventas"]),
        "monto_total" => number_format((float)$resumen["monto_total"], 2, '.', '')
    ],
    "ventas" => $ventas
]);
