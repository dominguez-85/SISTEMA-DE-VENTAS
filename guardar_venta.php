<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

include("conexion.php");

$resultado = null;
$venta_id = null;

// 🚩 Validar que lleguen los datos
if (empty($_POST['cliente_id']) || empty($_POST['tipo_pago']) || empty($_POST['tipo_comprobante']) || empty($_POST['productos_json'])) {
    $resultado = ["ok" => false, "msg" => "Faltan datos de la venta o productos"];
} else {
    $cliente_id   = $_POST['cliente_id'];
    $tipo_pago    = $_POST['tipo_pago'];
    $comprobante  = $_POST['tipo_comprobante'];
    $fecha        = date("Y-m-d H:i:s");
    $productos    = json_decode($_POST['productos_json'], true);
     
    
// ⭐ Validar que el código Yape no exista
$codigo_yape = $_POST['codigo_yape'];

if (!empty($codigo_yape)) {
    $stmtVer = $conexion->prepare("SELECT id FROM ventas WHERE codigo_yape = ?");
    $stmtVer->bind_param("s", $codigo_yape);
    $stmtVer->execute();
    $resVer = $stmtVer->get_result();

    if ($resVer->num_rows > 0) {

        $mensaje = "El código Yape '$codigo_yape' ya existe. Ingrese otro.";

        // 🔁 Redirigir de vuelta a registrar venta SIN borrar todo
        header("Location: ventas.php?error=" . urlencode($mensaje) . "&codigo_yape=" . urlencode($codigo_yape));
        exit;
    }
    $stmtVer->close();
}






    // 🚩 Validar productos
    if (!$productos || count($productos) === 0) {
        $resultado = ["ok" => false, "msg" => "No se recibieron productos"];
    } else {
        // 🚩 Iniciar transacción
        $conexion->begin_transaction();

        try {
            // Insertar cabecera de la venta
            $stmt = $conexion->prepare("INSERT INTO ventas (cliente_id, fecha, tipo_pago, comprobante, codigo_yape) VALUES (?, ?, ?, ?, ?)");
            if (!$stmt) throw new Exception("Error prepare ventas: " . $conexion->error);
            $stmt->bind_param("issss", $cliente_id, $fecha, $tipo_pago, $comprobante, $_POST['codigo_yape']);
            $stmt->execute();
            $venta_id = $stmt->insert_id;


 // pruena para enviar boleta a correo
// ===============================
// ===============================
// OBTENER DATOS DEL CLIENTE
// ===============================
$sqlCliente = "SELECT nombre, correo, telefono FROM clientes WHERE id = ?";
$stmtCliente = $conexion->prepare($sqlCliente);
$stmtCliente->bind_param("i", $cliente_id);
$stmtCliente->execute();
$cliente = $stmtCliente->get_result()->fetch_assoc();
$stmtCliente->close();

$nombre_cliente   = $cliente['nombre'] ?? '';
$correo_cliente   = $cliente['correo'] ?? '';
$telefono_cliente = $cliente['telefono'] ?? '';

// ===============================
// ENVIAR BOLETA POR CORREO
// ===============================
if (!empty($correo_cliente)) {
    try {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'dominguezvelias54@gmail.com';
        $mail->Password   = 'ltbqjzhmwsmzsode';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('dominguezvelias54@gmail.com', 'BN_SAC');
        $mail->addAddress($correo_cliente, $nombre_cliente);

        $mail->Subject = 'Boleta de venta - BN_SAC';
        $mail->Body =
            "Hola $nombre_cliente,\n\n" .
            "Gracias por su compra.\n\n" .
            "Puede descargar su boleta aquí:\n" .
            "http://localhost/BN_SAC/imprimir_venta.php?id=$venta_id\n\n" .
            "BN SAC";

        $mail->send();
    } catch (Exception $e) {
        // No interrumpir la venta si falla el correo
    }
}


            $stmt->close();

            // Preparar sentencia detalle UNA VEZ (antes del loop)
            $sqlDet = "
                INSERT INTO venta_detalle 
                (venta_id, producto_id, codigo_barras, descripcion, cantidad, precio, subtotal) 
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ";
            $stmtDet = $conexion->prepare($sqlDet);
            if (!$stmtDet) throw new Exception("Error prepare venta_detalle: " . $conexion->error);

            // Recorremos productos
            foreach ($productos as $p) {
                $producto_id = intval($p['id']);
                $cantidad    = intval($p['cantidad']);
                $precio      = floatval($p['precio']);
                $subtotal    = $cantidad * $precio;

                // 🚩 Verificar stock actual
                $sqlStock = "SELECT stock, codigo_barras, descripcion FROM productos WHERE id = ?";
                $stmtStock = $conexion->prepare($sqlStock);
                if (!$stmtStock) throw new Exception("Error prepare productos (stock): " . $conexion->error);
                $stmtStock->bind_param("i", $producto_id);
                $stmtStock->execute();
                $resStock = $stmtStock->get_result();
                $prod = $resStock->fetch_assoc();
                $stmtStock->close();

                if (!$prod) {
                    throw new Exception("Producto no encontrado (ID: $producto_id)");
                }

                if ($prod['stock'] < $cantidad) {
                    throw new Exception("Stock insuficiente para el producto: " . $prod['descripcion'] . " (Stock disponible: " . $prod['stock'] . ")");
                }

                // 🚩 Preparar variables (bind_param necesita variables, no expresiones)
                $cb = $prod['codigo_barras'];
                $desc = $prod['descripcion'];

                // 🚩 Insertar detalle
                // tipos: i (venta_id), i (producto_id), s (codigo_barras), s (descripcion), i (cantidad), d (precio), d (subtotal)
                if (!$stmtDet->bind_param("iissidd", $venta_id, $producto_id, $cb, $desc, $cantidad, $precio, $subtotal)) {
                    throw new Exception("Error bind_param detalle: " . $stmtDet->error);
                }
                if (!$stmtDet->execute()) {
                    throw new Exception("Error execute detalle: " . $stmtDet->error);
                }

                // 🚩 Descontar stock SOLO si no es proforma
                if ($comprobante !== 'proforma') {
                    $sqlUpdate = "UPDATE productos SET stock = stock - ? WHERE id = ?";
                    $stmtUpd = $conexion->prepare($sqlUpdate);
                    if (!$stmtUpd) throw new Exception("Error prepare update stock: " . $conexion->error);
                    $stmtUpd->bind_param("ii", $cantidad, $producto_id);
                    if (!$stmtUpd->execute()) {
                        $stmtUpd->close();
                        throw new Exception("Error update stock: " . $stmtUpd->error);
                    }
                    $stmtUpd->close();
                }
            }

            $stmtDet->close();
            $conexion->commit();

            $resultado = ["ok" => true, "msg" => "Venta registrada correctamente", "venta_id" => $venta_id];
        } catch (Exception $e) {
            $conexion->rollback();
            // Para debugging en desarrollo puedes registrar el error en error_log
            error_log("ERROR guardar_venta.php: " . $e->getMessage());
            $resultado = ["ok" => false, "msg" => "Error al guardar venta: " . $e->getMessage()];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
   <div class="row justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-lg">
            <div class="card-header text-center bg-primary text-white">
                <h4>Resultado de la Venta</h4>
            </div>
            <div class="card-body text-center">
                <?php if ($resultado['ok']): ?>
                    <div class="alert alert-success">
                        ✅ <?= htmlspecialchars($resultado['msg']) ?><br>
                        <strong>ID de Venta:</strong> <?= $venta_id ?>
                    </div>

                    <?php  
                    // Seleccionar archivo de impresión según tipo de comprobante
                    if ($comprobante === 'factura') {
                        $archivo = "imprimir_factura.php";
                    } elseif ($comprobante === 'boleta') {
                        $archivo = "imprimir_venta.php";
                    } else {
                        $archivo = "imprimir_venta.php"; // por si usas proforma
                    }
                    ?>

                    <a href="<?= $archivo ?>?id=<?= $venta_id ?>" target="_blank" class="btn btn-success">
                        🖨️ Imprimir <?= ucfirst($comprobante) ?>
                    </a>

                <?php else: ?>
                    <div class="alert alert-danger">
                        ❌ <?= htmlspecialchars($resultado['msg']) ?>
                    </div>
                <?php endif; ?>

<?php
$mensaje = urlencode(
    "Hola $nombre_cliente, gracias por su compra.\n" .
    "Aquí puede descargar su boleta:\n" .
    "http://localhost/BN_SAC/imprimir_venta.php?id=$venta_id"
);
$linkWhatsapp = "https://wa.me/51{$telefono_cliente}?text={$mensaje}";
?>

<a href="<?= $linkWhatsapp ?>" target="_blank" class="btn btn-success mt-2">
    📲 Enviar por WhatsApp
</a>


            </div>

            <div class="card-footer text-center">
                <a href="/BN_SAC/index.php" class="btn btn-secondary">Volver a inicio</a>
                <a href="ventas.php" class="btn btn-primary">Registrar otra venta</a>
            </div>
        </div>

    </div>
</div>

</div>

</body>
</html>
