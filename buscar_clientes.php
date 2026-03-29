<?php
include("conexion.php");

$busqueda = $_GET['q'] ?? '';

// 🔍 AHORA SOLO FILTRA POR DNI
$sql = "SELECT id, nombre, direccion AS lugar_origen, telefono, correo, dni, ruc, estado
        FROM clientes
        WHERE dni LIKE '%$busqueda%'
        ORDER BY id DESC";

$resultado = $conexion->query($sql);

$html = "";

if ($resultado->num_rows > 0) {
    while ($fila = $resultado->fetch_assoc()) {
        $html .= "<tr>
                    <td>{$fila['id']}</td>
                    <td>".htmlspecialchars($fila['nombre'])."</td>
                    <td>".htmlspecialchars($fila['lugar_origen'])."</td>
                    <td>".htmlspecialchars($fila['telefono'])."</td>
                    <td>".htmlspecialchars($fila['correo'])."</td>
                    <td>".($fila['dni']=='0' ? '' : htmlspecialchars($fila['dni']))."</td>
                    <td>".($fila['ruc']=='0' ? '' : htmlspecialchars($fila['ruc']))."</td>
                    <td>".($fila['estado']=='activo'
                        ? "<span class='badge bg-success'>Activo</span>"
                        : "<span class='badge bg-danger'>Inactivo</span>")."</td>
                    <td>
                        <a href='editar_cliente.php?id={$fila['id']}' class='btn btn-primary btn-sm'>Editar</a>
                        <a href='eliminar_cliente.php?id={$fila['id']}' class='btn btn-danger btn-sm' onclick='return confirm(\"¿Seguro?\");'>Eliminar</a>
                        <button class='btn btn-info btn-sm'
                            data-bs-toggle='modal'
                            data-bs-target='#historialModal'
                            onclick='cargarHistorial({$fila['id']}, \"".addslashes($fila['nombre'])."\")'>
                            Historial
                        </button>
                    </td>
                </tr>";
    }
} else {
    $html .= "<tr><td colspan='9' class='text-center'>No se encontraron resultados</td></tr>";
}

echo $html;
