<?php
include("conexion.php");

// Guardar producto al enviar formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo_barras = $_POST['codigo_barras'];
    $nombre_producto = $_POST['nombre_producto']; // NUEVO
    $unidad_medida = $_POST['unidad_medida']; // NUEVO
    $descripcion = $_POST['descripcion'];
    $precio_compra = $_POST['precio_compra'];
    $precio_venta = $_POST['precio_venta'];
    $stock = $_POST['stock'];
    $estado = $_POST['estado'];
    $fecha_ingreso = $_POST['fecha_ingreso'];
    $fecha_vencimiento = $_POST['fecha_vencimiento'];

    $sql = "INSERT INTO productos 
            (codigo_barras, nombre_producto, unidad_medida, descripcion, precio_compra, precio_venta, stock, estado, fecha_ingreso, fecha_vencimiento)
            VALUES 
            ('$codigo_barras', '$nombre_producto', '$unidad_medida', '$descripcion', '$precio_compra', '$precio_venta', '$stock', '$estado', '$fecha_ingreso', '$fecha_vencimiento')";

    if ($conexion->query($sql) === TRUE) {
        header("Location: productos.php");
        exit();
    } else {
        echo "Error al registrar: " . $conexion->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Producto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="text-center mb-4">Registrar Producto</h2>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" action="" id="formProducto">

                <!-- NUEVO CAMPO: Nombre del producto -->
                <div class="mb-3">
                    <label class="form-label">Nombre del producto</label>
                    <input type="text" name="nombre_producto" id="nombre_producto" 
                           class="form-control" required style="text-transform: uppercase;">
                </div>

                <!-- NUEVO CAMPO: Unidad de medida -->
                <div class="mb-3">
                    <label class="form-label">Unidad de medida</label>
                    <input type="text" name="unidad_medida" id="unidad_medida" 
                           class="form-control" required style="text-transform: uppercase;">
                </div>

                <div class="mb-3">
                    <label class="form-label">Código de barras</label>
                    <input type="text" name="codigo_barras" id="codigo_barras" 
                           class="form-control" required maxlength="14">
                    <div id="mensajeErrorCodigo" class="text-danger mt-1" style="display:none;">
                        ⚠️ Solo se permiten números (máximo 14 dígitos).
                    </div>
                </div>

<script>
// Solo números y máximo 14 dígitos
document.getElementById("codigo_barras").addEventListener("input", function () {

    // Eliminar cualquier caracter no numérico
    this.value = this.value.replace(/\D/g, "");

    // Limitar máximo a 14 números
    if (this.value.length > 14) {
        this.value = this.value.slice(0, 14);
    }
});
</script>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <input type="text" name="descripcion" id="descripcion" 
                           class="form-control" required style="text-transform: uppercase;">
                    <div id="mensajeErrorDescripcion" class="text-danger mt-1" style="display:none;">
                        ⚠️ Solo se permiten letras y espacios.
                    </div>
                </div>

<script>
// Convertir a mayúsculas mientras escribe
document.getElementById("descripcion").addEventListener("input", function() {
    this.value = this.value.toUpperCase();
});
</script>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de compra</label>
                        <input type="number" step="0.01" name="precio_compra" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Precio de venta</label>
                        <input type="number" step="0.01" name="precio_venta" class="form-control" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select" required>
                            <option value="HABIDO">HABIDO</option>
                            <option value="AGOTADO">AGOTADO</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de llegada</label>
                        <input type="date" name="fecha_ingreso" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Fecha de vencimiento</label>
                        <input type="date" name="fecha_vencimiento" class="form-control">
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="productos.php" class="btn btn-secondary">Volver</a>
                    <button type="submit" class="btn btn-primary">Guardar Producto</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// ==== VALIDAR CÓDIGO DE BARRAS ====
const codigoInput = document.getElementById("codigo_barras");
const mensajeErrorCodigo = document.getElementById("mensajeErrorCodigo");
const form = document.getElementById("formProducto");

codigoInput.addEventListener("keypress", function(e) {
    const char = String.fromCharCode(e.which);
    if (!/[0-9]/.test(char)) {
        e.preventDefault();
        mensajeErrorCodigo.style.display = "block";
        codigoInput.classList.add("is-invalid");
    } else {
        mensajeErrorCodigo.style.display = "none";
        codigoInput.classList.remove("is-invalid");
    }
});

codigoInput.addEventListener("paste", function(e) {
    const textoPegado = (e.clipboardData || window.clipboardData).getData('text');
    if (!/^[0-9]+$/.test(textoPegado)) {
        e.preventDefault();
        mensajeErrorCodigo.style.display = "block";
        codigoInput.classList.add("is-invalid");
    }
});

// ==== VALIDAR DESCRIPCIÓN (solo letras y espacios) ====
const descripcionInput = document.getElementById("descripcion");
const mensajeErrorDescripcion = document.getElementById("mensajeErrorDescripcion");

descripcionInput.addEventListener("keypress", function(e) {
    const char = String.fromCharCode(e.which);
    if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]$/.test(char)) {
        e.preventDefault();
        mensajeErrorDescripcion.style.display = "block";
        descripcionInput.classList.add("is-invalid");
    } else {
        mensajeErrorDescripcion.style.display = "none";
        descripcionInput.classList.remove("is-invalid");
    }
});

descripcionInput.addEventListener("paste", function(e) {
    const textoPegado = (e.clipboardData || window.clipboardData).getData('text');
    if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+$/.test(textoPegado)) {
        e.preventDefault();
        mensajeErrorDescripcion.style.display = "block";
        descripcionInput.classList.add("is-invalid");
    }
});

// Validar antes de enviar formulario
form.addEventListener("submit", function(e) {
    if (!/^[0-9]+$/.test(codigoInput.value)) {
        e.preventDefault();
        mensajeErrorCodigo.style.display = "block";
        alert("Por favor, ingresa solo números en el código de barras.");
        return;
    }

    if (!/^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+$/.test(descripcionInput.value)) {
        e.preventDefault();
        mensajeErrorDescripcion.style.display = "block";
        alert("Por favor, ingresa solo letras en la descripción.");
        return;
    }
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
