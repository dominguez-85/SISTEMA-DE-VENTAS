<?php
include("conexion.php");

$id = intval($_GET['id'] ?? 0);

// Obtener venta
$sql = "SELECT v.*, c.nombre as cliente 
        FROM ventas v
        LEFT JOIN clientes c ON v.cliente_id = c.id
        WHERE v.id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$venta = $res->fetch_assoc();
$stmt->close();

// Obtener detalle
$sqlDet = "SELECT * FROM venta_detalle WHERE venta_id = ?";
$stmtDet = $conexion->prepare($sqlDet);
$stmtDet->bind_param("i", $id);
$stmtDet->execute();
$detalle = $stmtDet->get_result();
$stmtDet->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imprimir <?= ($venta['comprobante'] === 'proforma') ? 'Proforma' : 'Venta' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">
<div class="container my-4">
    <div class="text-center">
        <?php
include("conexion.php");

$id = intval($_GET['id'] ?? 0);

// Obtener venta
$sql = "SELECT v.*, c.nombre as cliente 
        FROM ventas v
        LEFT JOIN clientes c ON v.cliente_id = c.id
        WHERE v.id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$venta = $res->fetch_assoc();
$stmt->close();

// Obtener detalle
$sqlDet = "SELECT * FROM venta_detalle WHERE venta_id = ?";
$stmtDet = $conexion->prepare($sqlDet);
$stmtDet->bind_param("i", $id);
$stmtDet->execute();
$detalle = $stmtDet->get_result();
$stmtDet->close();

// ↓↓↓↓ AQUÍ VA EL CÓDIGO NUEVO - OBTENER DATOS DE LA EMPRESA ↓↓↓↓
$sqlEmpresa = "SELECT * FROM empresa_config ORDER BY id DESC LIMIT 1";
$resultEmpresa = $conexion->query($sqlEmpresa);
$empresa = $resultEmpresa->fetch_assoc();

// Si no hay datos en la tabla, usar valores por defecto
if (!$empresa) {
    $empresa = [
        'nombre_empresa' => 'Mi Empresa S.A.C.',
        'ruc' => '12345678901',
        'telefono' => '947009711',
        'email' => 'ventas@miempresa.com',
        'direccion' => ''
    ];
}
// ↑↑↑↑ FIN DEL CÓDIGO NUEVO ↑↑↑↑
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Imprimir <?= ($venta['comprobante'] === 'proforma') ? 'Proforma' : 'Venta' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body onload="window.print()">
<div class="container my-4">
    <div class="text-center">
        <!-- Y aquí cambias los datos fijos por las variables -->
        <h2><?= htmlspecialchars($empresa['nombre_empresa']) ?></h2>
        <p>RUC: <?= htmlspecialchars($empresa['ruc']) ?></p>
        <p>Tel: <?= htmlspecialchars($empresa['telefono']) ?> - Correo: <?= htmlspecialchars($empresa['email']) ?></p>
        <hr>
        <h3>
            <?= strtoupper($venta['comprobante']) ?>
        </h3>
    </div>

    <!-- El resto de tu código igual... -->
            <?= strtoupper($venta['comprobante']) ?>
        </h3>
    </div>

    <p><strong>Cliente:</strong> <?= htmlspecialchars($venta['cliente'] ?? "Público General") ?></p>
    <p><strong>Fecha:</strong> <?= $venta['fecha'] ?></p>

    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>Código</th>
                <th>Descripción</th>
                <th>Cant.</th>
                <th>Precio</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $total = 0;
            while ($row = $detalle->fetch_assoc()): 
                $total += $row['subtotal'];
            ?>
            <tr>
                <td><?= $row['codigo_barras'] ?></td>
                <td><?= $row['descripcion'] ?></td>
                <td><?= $row['cantidad'] ?></td>
                <td><?= number_format($row['precio'], 2) ?></td>
                <td><?= number_format($row['subtotal'], 2) ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <h4 class="text-end">TOTAL: S/ <?= number_format($total, 2) ?></h4>
</div>
</body>
</html>
