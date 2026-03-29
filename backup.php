<?php
// Incluir tu conexión actual
include "conexion.php";

// Obtener todas las tablas
$tables = [];
$result = $conexion->query("SHOW TABLES");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

$backupSQL = "-- Backup generado: " . date("Y-m-d H:i:s") . "\n\n";
$backupSQL .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

foreach ($tables as $table) {

    // Obtener estructura de la tabla
    $res = $conexion->query("SHOW CREATE TABLE $table");
    $row = $res->fetch_assoc();

    $backupSQL .= "\n\n-- Estructura de tabla `$table`\n\n";
    $backupSQL .= "DROP TABLE IF EXISTS `$table`;\n";
    $backupSQL .= $row['Create Table'] . ";\n\n";

    // Obtener contenido de la tabla
    $data = $conexion->query("SELECT * FROM $table");
    if ($data->num_rows > 0) {
        $backupSQL .= "-- Datos de `$table`\n";

        while ($fila = $data->fetch_assoc()) {
            $cols = array_keys($fila);
            $vals = array_map(function ($v) use ($conexion) {
                return "'" . $conexion->real_escape_string($v) . "'";
            }, array_values($fila));

            $backupSQL .= "INSERT INTO `$table` (`" . implode("`,`", $cols) . "`) 
                VALUES (" . implode(",", $vals) . ");\n";
        }
    }
}

$backupSQL .= "\nSET FOREIGN_KEY_CHECKS=1;\n";

// Nombre del archivo
$nombreArchivo = "backup_" . date("Ymd_His") . ".sql";

// Descargar archivo
header("Content-Type: application/sql");
header("Content-Disposition: attachment; filename=$nombreArchivo");
echo $backupSQL;
exit;
?>
