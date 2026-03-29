<?php
include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function agregarProducto() {
            let tabla = document.getElementById("tablaProductos");
            let nuevaFila = tabla.insertRow(-1);

            let celda1 = nuevaFila.insertCell(0);
            let celda2 = nuevaFila.insertCell(1);
            let celda3 = nuevaFila.insertCell(2);
            let celda4 = nuevaFila.insertCell(3);

            celda1.innerHTML = '<input type="text" name="producto_id[]" class="form-control" placeholder="ID Producto" required>';
            celda2.innerHTML = '<input type="number" name="cantidad[]" class="form-control" min="1" value="1" required>';
            celda3.innerHTML = '<input type="number" name="precio_unitario[]" class="form-control" step="0.01" required>';
            celda4.innerHTML = '<button type="button" class="btn btn-danger" onclick="eliminarFila(this)">Eliminar</button>';
        }

        function eliminarFila(boton) {
            let fila = boton.parentNode.parentNode;
            fila.parentNode.removeChild(fila);
        }
    </script>
</head>
<body class="container mt-5">

<h2 class="mb-4">Registrar Venta</h2>

<form action="guardar_venta.php" method="POST">
    <!-- Cliente -->
    <div class="mb-3">
        <label class="form-label">Cliente ID</label>
        <input type="text" name="cliente_id" class="form-control" required>
    </div>

    <!-- Fecha -->
    <div class="mb-3">
        <label class="form-label">Fecha</label>
        <input type="date" name="fecha" class="form-control" required>
    </div>

    <!-- Tabla de productos -->
    <h5>Productos</h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID Producto</th>
                <th>Cantidad</th>
                <th>Precio Unitario</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody id="tablaProductos">
            <tr>
                <td><input type="text" name="producto_id[]" class="form-control" placeholder="ID Producto" required></td>
                <td><input type="number" name="cantidad[]" class="form-control" min="1" value="1" required></td>
                <td><input type="number" name="precio_unitario[]" class="form-control" step="0.01" required></td>
                <td><button type="button" class="btn btn-danger" onclick="eliminarFila(this)">Eliminar</button></td>
            </tr>
        </tbody>
    </table>

    <button type="button" class="btn btn-secondary mb-3" onclick="agregarProducto()">Agregar Producto</button>
    <br>

    <!-- Campo oculto para estado -->
    <input type="hidden" name="estado" value="pendiente">

    <button type="submit" class="btn btn-primary">Guardar Venta</button>
    <a href="/sistema_contrataciones_muni/index.php" class="btn btn-secondary">Volver a inicio</a>
</form>

</body>
</html>
