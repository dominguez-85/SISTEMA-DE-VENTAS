<?php
include("conexion.php");

// --- Ventas al contado ---
$sqlContado = "
    SELECT SUM(vd.subtotal) AS total
    FROM ventas v
    INNER JOIN venta_detalle vd ON v.id = vd.venta_id
    WHERE v.tipo_pago = 'Contado'
";
$resContado = $conexion->query($sqlContado);
$ventas_contado = $resContado->fetch_assoc()['total'] ?? 0;

// --- Ventas al crédito ---
$sqlCredito = "
    SELECT SUM(vd.subtotal) AS total
    FROM ventas v
    INNER JOIN venta_detalle vd ON v.id = vd.venta_id
    WHERE v.tipo_pago = 'Credito'
";
$resCredito = $conexion->query($sqlCredito);
$ventas_credito = $resCredito->fetch_assoc()['total'] ?? 0;

// --- Egresos (si tienes tabla egresos) ---
$sqlEgresos = "SELECT SUM(monto) AS total FROM egresos";
$resEgresos = $conexion->query($sqlEgresos);
$egresos = $resEgresos ? ($resEgresos->fetch_assoc()['total'] ?? 0) : 0;

// --- Total en caja (solo contado - egresos) ---
$total_caja = $ventas_contado - $egresos;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Caja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h3 class="mb-4">📊 Reporte de Caja</h3>

    <div class="card shadow p-4">
        <p><strong>$<?= number_format($ventas_contado, 2) ?></strong> Ventas al contado</p>
        <p><strong>$<?= number_format($ventas_credito, 2) ?></strong> Ventas al crédito</p>
        <p><strong>-$<?= number_format($egresos, 2) ?></strong> Egresos</p>
        <hr>
        <h5>Total en caja: <strong>$<?= number_format($total_caja, 2) ?></strong></h5>
    </div>

    <button class="btn btn-success mt-3" onclick="window.print()">🖨️ Imprimir</button>
</div>
</body>
</html>
