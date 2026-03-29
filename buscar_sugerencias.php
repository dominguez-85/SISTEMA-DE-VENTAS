<?php
include("conexion.php");

$texto = $_GET['texto'] ?? '';

$sql = "SELECT descripcion 
        FROM productos 
        WHERE descripcion LIKE ? 
        ORDER BY descripcion 
        LIMIT 10";

$stmt = $conexion->prepare($sql);
$param = "%$texto%";
$stmt->bind_param("s", $param);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        echo "<div style='padding:8px; border-bottom:1px solid #eee; cursor:pointer;' 
                onclick='seleccionar(\"".$row['descripcion']."\")'>
                ".$row['descripcion']."
              </div>";
    }
} else {
    echo "<div style='padding:8px;'>Sin resultados</div>";
}
?>
