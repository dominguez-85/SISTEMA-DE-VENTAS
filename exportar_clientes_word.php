<?php
include("conexion.php");

// Encabezados para forzar descarga en Word
header("Content-type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=clientes.doc");
header("Pragma: no-cache");
header("Expires: 0");

// Consulta clientes (agregado el campo correo)
$sql = "SELECT id, nombre, direccion AS lugar_origen, telefono, correo, estado, dni, ruc FROM clientes ORDER BY id DESC";
$resultado = $conexion->query($sql);

// Construcción de tabla
echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
echo "<tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Lugar de origen</th>
        <th>Celular</th>
        <th>Correo electrónico</th>
        <th>DNI</th>
        <th>RUC</th>
        <th>Estado</th>
      </tr>";

if ($resultado && $resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$fila['id']."</td>";
        echo "<td>".$fila['nombre']."</td>";
        echo "<td>".$fila['lugar_origen']."</td>";
        echo "<td>".$fila['telefono']."</td>";
        echo "<td>".$fila['correo']."</td>";
        echo "<td>".$fila['dni']."</td>";
        echo "<td>".$fila['ruc']."</td>";
        echo "<td>".$fila['estado']."</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>No hay clientes registrados</td></tr>";
}
echo "</table>";
?>
