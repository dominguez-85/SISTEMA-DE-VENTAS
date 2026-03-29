<?php
include("conexion.php");

// Consulta para obtener todos los productos
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

// Nombre del archivo
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=productos.xls");

// Imprimir encabezado de la tabla
echo "Código de barras\tDescripción\tPrecio Compra\tPrecio Venta\tUtilidad\tStock\tEstado\tFecha Ingreso\tFecha Vencimiento\n";

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $utilidad = $fila['precio_venta'] - $fila['precio_compra'];
        echo "{$fila['codigo_barras']}\t{$fila['descripcion']}\t{$fila['precio_compra']}\t{$fila['precio_venta']}\t{$utilidad}\t{$fila['stock']}\t{$fila['estado']}\t{$fila['fecha_ingreso']}\t{$fila['fecha_vencimiento']}\n";
    }
}
exit;
?>
