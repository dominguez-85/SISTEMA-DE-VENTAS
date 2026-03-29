<?php
session_start();
$rol = $_SESSION['rol'] ?? '';
include("conexion.php");

// Filtros
$where = [];
if (!empty($_GET['buscar_nombre'])) {
    $nombre = $conexion->real_escape_string($_GET['buscar_nombre']);
    $where[] = "descripcion LIKE '%$nombre%'";
}
if (!empty($_GET['buscar_estado'])) {
    $estado = $conexion->real_escape_string($_GET['buscar_estado']);
    $where[] = "estado='$estado'";
}
if (!empty($_GET['buscar_fecha'])) {
    $fecha = $conexion->real_escape_string($_GET['buscar_fecha']);
    $where[] = "fecha_vencimiento='$fecha'";  // ← CAMBIADO A fecha_vencimiento
}

$sql = "SELECT * FROM productos";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$resultado = $conexion->query($sql);

// Variable para detectar si hay productos con stock bajo
$hay_stock_bajo = false;
$productos_bajos = [];
if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        if ($fila['stock'] <= 10) {
            $hay_stock_bajo = true;
            $productos_bajos[] = $fila['descripcion'] . " (Stock: " . $fila['stock'] . ")";
        }
    }
    // Reiniciamos el puntero para recorrer otra vez resultados en la tabla
    $resultado->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 230px;
            background-color: #212529;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
        }
        .sidebar h4 {
            color: #0dcaf0;
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #b28f5fff;
            color: white;
        }
        .logout {
            background-color: #dc3545;
            text-align: center;
            margin-top: auto;
        }
        .container {
            flex-grow: 1;
            padding: 25px;
        }
    </style>

</head>
<body>

<!-- Menú lateral actualizado -->
<div class="sidebar">
    <h4>BN SAC</h4>
   <div class="user mb-3">👤 <?= $_SESSION['usuario'] ?? 'Usuario' ?></div>

    <a href="index.php"><i class="bi bi-house"></i> Inicio</a>
    <a href="ventas.php"><i class="bi bi-cart-check"></i> Ventas</a>
    <a href="productos.php" class="active"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="clientes.php"><i class="bi bi-people"></i> Clientes</a>
    <a href="caja.php"><i class="bi bi-cash-coin"></i> Caja</a>
<?php if ($rol === 'admin'): ?>
<a href="personas.php"><i class="bi bi-person-lines-fill"></i> Personas</a>
<?php endif; ?>

    <a href="reportes.php" class="<?= $pagina_actual=='reportes.php'?'active':'' ?>"><i class="bi bi-journal-text"></i> Reportes</a>

    <a href="logout.php" class="logout text-white"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>

<div class="container mt-4">
    <h2 class="mb-4">PRODUCTOS</h2>
    
    <!-- Botones alineados -->
    <div class="d-flex mb-3 gap-2">
        <a href="index.php" class="btn btn-secondary">Volver al Inicio</a>
        <a href="registrar_producto.php" class="btn btn-success">+ Nuevo Producto</a>
        <a href="exportar_excel.php" class="btn btn-success">Exportar a Excel</a>
        <a href="exportar_word.php" class="btn btn-primary">Exportar a Word</a>
    </div>

    <!-- Filtros de búsqueda -->
  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4 position-relative">

        <input type="text" id="buscar_nombre" name="buscar_nombre" class="form-control" 
       placeholder="Buscar por descripción" autocomplete="off"
       value="<?= isset($_GET['buscar_nombre']) ? htmlspecialchars($_GET['buscar_nombre']) : '' ?>">


        <!-- RESULTADOS DE BÚSQUEDA EN VIVO -->
        <div id="resultados" 
             style="position:absolute; top: 40px; left:0; width:100%; background:white; 
                    border:1px solid #ccc; z-index:1000; display:none; max-height:200px; overflow-y:auto;">
        </div>

    </div>

    <div class="col-md-3">
        <select name="buscar_estado" class="form-select">
            <option value="">Todos los estados</option>
            <option value="HABIDO" <?= (isset($_GET['buscar_estado']) && $_GET['buscar_estado']=='HABIDO') ? 'selected' : '' ?>>HABIDO</option>
            <option value="AGOTADO" <?= (isset($_GET['buscar_estado']) && $_GET['buscar_estado']=='AGOTADO') ? 'selected' : '' ?>>AGOTADO</option>
        </select>
    </div>

    <div class="col-md-3 position-relative">
        <label for="buscar_fecha" style="position: absolute; top: -20px; left: 3; font-size: 0.8rem; color: #f52222ff;">Fecha de vencimiento</label>
        <input type="date" name="buscar_fecha" id="buscar_fecha" class="form-control">
    </div>

    <div class="col-md-2">
        <button type="submit" class="btn btn-primary w-100">Filtrar</button>
    </div>
</form>

    <!-- Mensaje emergente si hay stock bajo -->
    <?php if ($hay_stock_bajo): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠ Atención:</strong> Algunos productos están por acabarse.<br>
            <?php foreach ($productos_bajos as $p): ?>
                • <?= $p ?><br>
            <?php endforeach; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    <?php endif; ?>

    <!-- Tabla de productos -->
    <table class="table table-bordered table-striped">
        <thead class="table-dark text-center">
            <tr>
                <th>#</th>
                <th>Código de barras</th>
                <th>Nombre</th>
                <th>U.Medida</th>
                <th>Descripción</th>
                <th>P. compra</th>
                <th>P. venta</th>
                <th>Utilidad</th>
                <th>Stock</th>
                <th>Estado</th>
                <th>F. Ingreso</th>
                <th>F. Vencimiento</th>
                <th>Opciones</th>
            </tr>
        </thead>
        <tbody>
        <?php
        if ($resultado && $resultado->num_rows > 0) {
            $contador = 1;
            while ($fila = $resultado->fetch_assoc()) {
                $utilidad = $fila['precio_venta'] - $fila['precio_compra'];

                // Verificar stock bajo
                $alerta = "";
                if ($fila['stock'] <= 10) {
                    $alerta = '<span class="badge bg-danger">¡Stock bajo!</span>';
                }

                echo "<tr>";
                echo "<td>" . $contador++ . "</td>";
                echo "<td>" . $fila['codigo_barras'] . "</td>";
                echo "<td>" . $fila['nombre_producto'] . "</td>";  // NUEVO
                echo "<td>" . $fila['unidad_medida'] . "</td>";    // NUEVO
                echo "<td>" . $fila['descripcion'] . "</td>";
                echo "<td>S/. " . number_format($fila['precio_compra'], 2) . "</td>";
                echo "<td>S/. " . number_format($fila['precio_venta'], 2) . "</td>";
                echo "<td>S/. " . number_format($utilidad, 2) . "</td>";
                echo "<td>" . $fila['stock'] . " $alerta</td>";
                echo "<td>" . $fila['estado'] . "</td>";
                echo "<td>" . $fila['fecha_ingreso'] . "</td>";
                echo "<td>" . $fila['fecha_vencimiento'] . "</td>";
                echo "<td class='text-center'>
                        <a href='aumentar_stock.php?id=" . $fila['id'] . "' class='btn btn-sm btn-primary mb-1'>+ Stock</a>
                        <a href='disminuir_stock.php?id=" . $fila['id'] . "' class='btn btn-sm btn-warning mb-1'>- Stock</a>
                        <a href='editar_producto.php?id=" . $fila['id'] . "' class='btn btn-sm btn-info mb-1'>Editar</a>
                        <a href='eliminar_producto.php?id=" . $fila['id'] . "' class='btn btn-sm btn-danger mb-1'
                           onclick=\"return confirm('¿Seguro que deseas eliminar este producto?');\">Eliminar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='11' class='text-center'>No hay productos registrados</td></tr>";
        }
        ?>

        </tbody>
    </table>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById("buscar_nombre").addEventListener("keyup", function() {
    let texto = this.value;

    if (texto.length < 1) {
        document.getElementById("resultados").style.display = "none";
        return;
    }

    fetch("buscar_sugerencias.php?texto=" + texto)

        .then(response => response.text())
        .then(data => {
            let contenedor = document.getElementById("resultados");
            contenedor.innerHTML = data;
            contenedor.style.display = "block";
        });
});

// Al seleccionar un resultado
function seleccionar(texto) {
    document.getElementById("buscar_nombre").value = texto;
    document.getElementById("resultados").style.display = "none";
}
</script>

</body>
</html>
