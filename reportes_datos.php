<?php

include "conexion.php";
header('Content-Type: application/json; charset=utf-8');
error_reporting(0);

$tipo = $_GET['tipo'] ?? '';

if (!$conexion) {
    echo json_encode(["error" => "Error de conexión a la base de datos."]);
    exit;
}

switch ($tipo) {

    // 🔹 1. Ventas (por tipo de pago)
    case 'ventas':
        $filtro_pago = $_GET['pago'] ?? '';
        $where = '';
        if ($filtro_pago != '') {
            $where = "AND v.tipo_pago = '$filtro_pago'";
        }

        $sql = "SELECT 
                    v.id,
                    c.nombre AS cliente,
                    v.fecha,
                    v.tipo_pago,
                    SUM(d.subtotal) AS total
                FROM ventas v
                LEFT JOIN clientes c ON v.cliente_id = c.id
                JOIN venta_detalle d ON v.id = d.venta_id
                WHERE 1 $where
                GROUP BY v.id, c.nombre, v.fecha, v.tipo_pago
                ORDER BY v.fecha DESC";

        $res = $conexion->query($sql);
        if (!$res) {
            echo json_encode(["ok" => false, "error" => mysqli_error($conexion)]);
            break;
        }

        $ventas = [];
        while ($fila = $res->fetch_assoc()) $ventas[] = $fila;

        echo json_encode([
            "ok" => true,
            "total" => count($ventas),
            "ventas" => $ventas
        ]);
        break;


    // 🔹 2. Reporte de caja (VENTAS + CAJA)
    case 'caja':
        // 1️⃣ Ventas al contado
        $sql_contado = "SELECT SUM(d.subtotal) AS total_contado
                        FROM ventas v
                        JOIN venta_detalle d ON v.id = d.venta_id
                        WHERE v.tipo_pago = 'contado'";
        $res1 = $conexion->query($sql_contado);
        $total_contado = $res1 && $res1->num_rows > 0 ? floatval($res1->fetch_assoc()['total_contado']) : 0;

        // 2️⃣ Ventas por Yape
        $sql_yape = "SELECT SUM(d.subtotal) AS total_yape
                     FROM ventas v
                     JOIN venta_detalle d ON v.id = d.venta_id
                     WHERE v.tipo_pago = 'yape'";
        $res2 = $conexion->query($sql_yape);
        $total_yape = $res2 && $res2->num_rows > 0 ? floatval($res2->fetch_assoc()['total_yape']) : 0;

        // 3️⃣ Ingresos y Egresos desde la tabla caja
        $sql_caja = "SELECT fecha, tipo AS tipo_movimiento, descripcion, monto FROM caja ORDER BY fecha DESC";
        $res3 = $conexion->query($sql_caja);

        $movimientos = [];
        $ingresos = 0;
        $egresos = 0;

        while ($fila = $res3->fetch_assoc()) {
            if (strtolower($fila['tipo_movimiento']) === 'ingreso') $ingresos += $fila['monto'];
            else $egresos += $fila['monto'];
            $movimientos[] = $fila;
        }

        // 4️⃣ Calcular el total general de caja
        $total_general = $total_contado + $total_yape + $ingresos - $egresos;

        echo json_encode([
            "ok" => true,
            "ventas_contado" => $total_contado,
            "ventas_yape" => $total_yape,
            "ingresos" => $ingresos,
            "egresos" => $egresos,
            "total_general" => $total_general,
            "movimientos" => $movimientos
        ]);
        break;


    // 🔹 3. Ventas por año
    case 'ventas_anio':
        $sql = "SELECT 
                    YEAR(v.fecha) AS anio,
                    SUM(d.subtotal) AS total_anual
                FROM ventas v
                JOIN venta_detalle d ON v.id = d.venta_id
                GROUP BY YEAR(v.fecha)
                ORDER BY anio DESC";
        $res = $conexion->query($sql);
        $datos = [];
        while ($fila = $res->fetch_assoc()) $datos[] = $fila;

        echo json_encode(["ok" => true, "anios" => $datos]);
        break;


    // 🔹 4. Ventas por mes (de un año específico)
    case 'ventas_mes':
        $anio = $_GET['anio'] ?? date('Y');
        $sql = "SELECT 
                    MONTH(v.fecha) AS mes,
                    SUM(d.subtotal) AS total_mes
                FROM ventas v
                JOIN venta_detalle d ON v.id = d.venta_id
                WHERE YEAR(v.fecha) = '$anio'
                GROUP BY MONTH(v.fecha)
                ORDER BY mes ASC";
        $res = $conexion->query($sql);
        $datos = [];
        while ($fila = $res->fetch_assoc()) $datos[] = $fila;

        echo json_encode(["ok" => true, "anio" => $anio, "meses" => $datos]);
        break;


    // 🔹 5. Productos más vendidos
    case 'mas_vendidos':
        $sql = "SELECT p.descripcion, p.stock, p.precio_venta, SUM(d.cantidad) AS total_vendido
                FROM productos p
                JOIN venta_detalle d ON p.id = d.producto_id
                GROUP BY p.id, p.descripcion, p.stock, p.precio_venta
                ORDER BY total_vendido DESC
                LIMIT 10";

        $res = $conexion->query($sql);
        if (!$res) {
            echo json_encode(["ok" => false, "error" => $conexion->error]);
            break;
        }

        $datos = [];
        while ($fila = $res->fetch_assoc()) {
            $fila['precio_venta'] = number_format($fila['precio_venta'], 2);
            $datos[] = $fila;
        }

        echo json_encode(["ok" => true, "productos" => $datos]);
        break;


    // 🔹 6. Productos menos vendidos (corregido)
    case 'menos_vendidos':
        $sql = "SELECT p.descripcion, p.stock, p.precio_venta,
                       COALESCE(SUM(d.cantidad), 0) AS total_vendido
                FROM productos p
                LEFT JOIN venta_detalle d ON p.id = d.producto_id
                GROUP BY p.id, p.descripcion, p.stock, p.precio_venta
                ORDER BY total_vendido ASC, p.descripcion ASC
                LIMIT 10";

        $res = $conexion->query($sql);
        if (!$res) {
            echo json_encode(["ok" => false, "error" => $conexion->error]);
            break;
        }

        $datos = [];
        while ($fila = $res->fetch_assoc()) {
            $fila['precio_venta'] = number_format($fila['precio_venta'], 2);
            $fila['total_vendido'] = intval($fila['total_vendido']);
            $datos[] = $fila;
        }

        echo json_encode(["ok" => true, "productos" => $datos]);
        break;


    // 🔹 7. Productos nunca vendidos
    case 'nunca_vendidos':
        $sql = "SELECT p.descripcion, p.precio_venta, p.stock, p.estado
                FROM productos p
                LEFT JOIN venta_detalle d ON p.id = d.producto_id
                WHERE d.id IS NULL
                ORDER BY p.descripcion ASC";
        $res = $conexion->query($sql);

        if (!$res) {
            echo json_encode(["ok" => false, "error" => $conexion->error]);
            break;
        }

        $datos = [];
        while ($fila = $res->fetch_assoc()) {
            $fila['precio_venta'] = number_format($fila['precio_venta'], 2);
            $fila['stock'] = $fila['stock'] ?? 0;
            $datos[] = $fila;
        }

        echo json_encode([
            "ok" => true,
            "productos" => $datos
        ]);
        break;


    // ❌ Tipo desconocido
    default:
        echo json_encode(["ok" => false, "error" => "Tipo inválido"]);
        break;

// 🔹 8. Productos con baja existencia
case 'baja_existencia':
    $limite = 1; // Puedes mantenerlo para mostrar el límite de alerta visual
    $sql = "SELECT id, descripcion, stock, precio_venta, estado
            FROM productos
            ORDER BY stock ASC"; // ✅ Muestra todos los productos, de menor a mayor stock

    $res = $conexion->query($sql);

    if (!$res) {
        echo json_encode(["ok" => false, "error" => $conexion->error]);
        break;
    }

    $datos = [];
    while ($fila = $res->fetch_assoc()) {
        $fila['precio_venta'] = number_format($fila['precio_venta'], 2);
        $datos[] = $fila;
    }

    echo json_encode([
        "ok" => true,
        "productos" => $datos,
        "limite" => $limite
    ]);
    break;
//////////////////////////////////////////////////////////////////////////////////////////
   case 'inventario':
    $sql = "SELECT id, descripcion, stock, precio_compra, precio_venta, estado 
            FROM productos
            ORDER BY stock ASC";
    $res = $conexion->query($sql);

    if (!$res) {
        echo json_encode(["ok" => false, "error" => $conexion->error]);
        break;
    }

    $productos = [];
    while ($fila = $res->fetch_assoc()) {
        $fila['precio_compra'] = number_format($fila['precio_compra'], 2);
        $fila['precio_venta'] = number_format($fila['precio_venta'], 2);
        $productos[] = $fila;
    }

    echo json_encode(["ok" => true, "productos" => $productos]);
    break;




}
?>
