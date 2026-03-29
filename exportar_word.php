<?php
include("conexion.php");

// Consulta para obtener todos los productos
$sql = "SELECT * FROM productos";
$resultado = $conexion->query($sql);

// Nombre del archivo
header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=productos.doc");

// Tabla HTML
echo "<table border='1'>";
echo "<tr>
        <th>Código de barras</th>
        <th>Descripción</th>
        <th>Precio Compra</th>
        <th>Precio Venta</th>
        <th>Utilidad</th>
        <th>Stock</th>
        <th>Estado</th>
        <th>Fecha Ingreso</th>
        <th>Fecha Vencimiento</th>
      </tr>";

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $utilidad = $fila['precio_venta'] - $fila['precio_compra'];
        echo "<tr>
                <td>{$fila['codigo_barras']}</td>
                <td>{$fila['descripcion']}</td>
                <td>{$fila['precio_compra']}</td>
                <td>{$fila['precio_venta']}</td>
                <td>{$utilidad}</td>
                <td>{$fila['stock']}</td>
                <td>{$fila['estado']}</td>
                <td>{$fila['fecha_ingreso']}</td>
                <td>{$fila['fecha_vencimiento']}</td>
              </tr>";
    }
}
echo "</table>";
exit;
?>
