<?php
include("conexion.php");

$texto = isset($_GET['texto']) ? $conexion->real_escape_string($_GET['texto']) : '';

if ($texto == '') {
    echo '';
    exit;
}

$sql = "SELECT id, codigo_barras, descripcion, precio_venta, stock 
        FROM productos 
        WHERE descripcion LIKE '%$texto%' 
           OR codigo_barras LIKE '%$texto%'
        LIMIT 10";

$res = $conexion->query($sql);

if ($res->num_rows == 0) {
    echo '<div class="sugerencia-item sin-resultados">Sin resultados</div>';
    exit;
}

while ($p = $res->fetch_assoc()) {
    echo "
        <div class='sugerencia-item' 
             data-id='{$p['id']}'
             data-codigo='{$p['codigo_barras']}'
             data-descripcion=\"".htmlspecialchars($p['descripcion'])."\"
             data-precio='{$p['precio_venta']}'
             data-stock='{$p['stock']}'>
             
             {$p['descripcion']}  
             <small class='text-muted'>(Stock: {$p['stock']})</small>
        </div>
    ";
}
?>
