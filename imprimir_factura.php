<?php
include("conexion.php");

$id = intval($_GET['id'] ?? 0);

// Obtener venta + datos del cliente
$sql = "SELECT v.*, 
               c.nombre AS nombre_cliente,
               c.direccion,
               c.telefono,
               c.correo,
               c.dni,
               c.ruc AS ruc_cliente
        FROM ventas v
        LEFT JOIN clientes c ON v.cliente_id = c.id
        WHERE v.id = ?";

$stmt = $conexion->prepare($sql);
if (!$stmt) {
    die("ERROR en prepare venta: " . $conexion->error);
}
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$venta = $res->fetch_assoc();
$stmt->close();

// Obtener detalle
$sqlDet = "SELECT * FROM venta_detalle WHERE venta_id = ?";
$stmtDet = $conexion->prepare($sqlDet);
if (!$stmtDet) {
    die("ERROR en prepare detalle: " . $conexion->error);
}
$stmtDet->bind_param("i", $id);
$stmtDet->execute();
$detalle = $stmtDet->get_result();
$stmtDet->close();

// Datos de la empresa
$sqlEmpresa = "SELECT * FROM empresa_config ORDER BY id DESC LIMIT 1";
$resEmp = $conexion->query($sqlEmpresa);
$empresa = $resEmp->fetch_assoc();

if (!$empresa) {
    $empresa = [
        'nombre_empresa' => 'Mi Empresa S.A.C.',
        'ruc' => '12345678901',
        'telefono' => '--------',
        'email' => '--------',
        'direccion' => ''
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura <?= $venta['id'] ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body onload="window.print()">
<div class="container my-4">

    <div class="text-center">
        <h2><?= htmlspecialchars($empresa['nombre_empresa']) ?></h2>
        <p>RUC: <?= htmlspecialchars($empresa['ruc']) ?></p>
        <p>Tel: <?= htmlspecialchars($empresa['telefono']) ?> - Correo: <?= htmlspecialchars($empresa['email']) ?></p>
        <hr>
        <h3>FACTURA</h3>
    </div>

    <!-- Datos del cliente -->
    <p><strong>Razón Social / Cliente:</strong> <?= htmlspecialchars($venta['nombre_cliente'] ?? "SIN NOMBRE") ?></p>
    <p><strong>RUC:</strong> <?= htmlspecialchars($venta['ruc_cliente'] ?? "SIN RUC") ?></p>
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
