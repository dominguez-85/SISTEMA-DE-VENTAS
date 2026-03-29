<?php
include("conexion.php");

// Verificar que venga el id
if (!isset($_GET['id'])) {
    die("Error: No se proporcionó un ID de producto.");
}

$id = $_GET['id'];

// Obtener datos del producto
$sql = "SELECT * FROM productos WHERE id = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    die("Error: Producto no encontrado.");
}

$producto = $resultado->fetch_assoc();

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_barras = $_POST['codigo_barras'];
    $nombre_producto = $_POST['nombre_producto'];
    $unidad_medida = $_POST['unidad_medida'];
    $descripcion = $_POST['descripcion'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];
    $estado = $_POST['estado'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $fecha_vencimiento = $_POST['fecha_vencimiento'];

    $sql_update = "UPDATE productos SET 
        codigo_barras='$codigo_barras',
        nombre_producto='$nombre_producto',
        unidad_medida='$unidad_medida',
        descripcion='$descripcion',
        precio_compra='$precio_compra',
        precio_venta='$precio_venta',
        stock='$stock',
        estado='$estado',
        fecha_ingreso='$fecha_ingreso',
        fecha_vencimiento='$fecha_vencimiento'
        WHERE id=$id";

    if ($conexion->query($sql_update) === TRUE) {
        header("Location: productos.php");
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">Editar Producto</h2>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Código de barras</label>
                   <input type="text" 
       name="codigo_barras" 
       id="codigo_barras"
       class="form-control"
       required 
       maxlength="14"
       value="<?= $producto['codigo_barras'] ?>">

<div id="mensajeErrorCodigo" class="text-danger mt-1" style="display:none;">
    ⚠️ Solo se permiten números (máximo 14 dígitos).
</div>

                </div>

                <!-- NUEVO CAMPO -->
                <div class="mb-3">
                    <label class="form-label">Nombre del producto</label>
                    <input type="text" name="nombre_producto" class="form-control" value="<?= $producto['nombre_producto'] ?>" required>
                </div>

                <!-- NUEVO CAMPO -->
                <div class="mb-3">
                    <label class="form-label">Unidad de medida</label>
                    <input type="text" name="unidad_medida" class="form-control" value="<?= $producto['unidad_medida'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" 
       name="descripcion" 
       id="descripcion"
       class="form-control" 
       value="<?= $producto['descripcion'] ?>" 
       required>

<div id="errorDescripcion" class="text-danger mt-1" style="display:none;">
    ⚠️ Solo se permiten letras y espacios.
</div>

                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de compra</label>
                        <input type="number" step="0.01" name="precio_compra" class="form-control" value="<?= $producto['precio_compra'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de venta</label>
                        <input type="number" step="0.01" name="precio_venta" class="form-control" value="<?= $producto['precio_venta'] ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" value="<?= $producto['stock'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="HABIDO" <?= $producto['estado'] == 'HABIDO' ? 'selected' : '' ?>>HABIDO</option>
                            <option value="AGOTADO" <?= $producto['estado'] == 'AGOTADO' ? 'selected' : '' ?>>AGOTADO</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de llegada</label>
                        <input type="date" name="fecha_ingreso" class="form-control" value="<?= $producto['fecha_ingreso'] ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de vencimiento</label>
                        <input type="date" name="fecha_vencimiento" class="form-control" value="<?= $producto['fecha_vencimiento'] ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="productos.php" class="btn btn-secondary">Volver</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>

            </form>
        </div>
    </div>
</div>

 <!-- VALIDACIONES CON MENSAJES -->

<script>
document.addEventListener("DOMContentLoaded", function () {

    // VALIDACIÓN DE CÓDIGO DE BARRAS (ya agregado antes)
    const inputCodigo = document.getElementById("codigo_barras");
    const errorCodigo = document.getElementById("mensajeErrorCodigo");

    inputCodigo.addEventListener("input", function () {
        let valor = inputCodigo.value;

        if (!/^\d{0,14}$/.test(valor)) {
            errorCodigo.style.display = "block";
            inputCodigo.value = valor.replace(/\D/g, "").substring(0, 14);
        } else {
            errorCodigo.style.display = "none";
        }
    });

    // ⭐ VALIDACIÓN SOLO LETRAS PARA DESCRIPCIÓN
    const inputDescripcion = document.getElementById("descripcion");
    const errorDescripcion = document.getElementById("errorDescripcion");

    inputDescripcion.addEventListener("input", function () {
        let valor = inputDescripcion.value;

        // Permitir letras (mayus, minus) y espacios
        if (!/^[A-Za-zÁÉÍÓÚáéíóúÑñ ]*$/.test(valor)) {
            errorDescripcion.style.display = "block";
            inputDescripcion.value = valor.replace(/[^A-Za-zÁÉÍÓÚáéíóúÑñ ]/g, "");
        } else {
            errorDescripcion.style.display = "none";
        }
    });

});
</script>


 <!-- VALIDACIONES CON MENSAJES -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
