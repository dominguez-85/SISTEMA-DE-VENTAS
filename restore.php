<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["archivo_sql"])) {

    $archivo = $_FILES["archivo_sql"]["tmp_name"];

    if (!file_exists($archivo)) {
        die("Error: No se subió archivo SQL.");
    }

    $sql = file_get_contents($archivo);

    // Ejecutar múltiples instrucciones
    if ($conexion->multi_query($sql)) {
        do { } while ($conexion->more_results() && $conexion->next_result());

        echo "<script>alert('✔ Restauración completada correctamente'); 
        window.location='restore.php';</script>";
    } else {
        echo "<script>alert('❌ Error al restaurar: " . $conexion->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restaurar Base de Datos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-danger text-white text-center">
            <h3>Restaurar Base de Datos</h3>
        </div>
        <div class="card-body">
            <p class="text-danger fw-bold">
                ⚠ ADVERTENCIA: Esto reemplazará por completo los datos actuales de la base de datos.
            </p>

            <form method="POST" enctype="multipart/form-data">
                <label class="form-label">Selecciona un archivo .sql</label>
                <input class="form-control" type="file" name="archivo_sql" accept=".sql" required>

                <button class="btn btn-danger mt-3">Restaurar</button>
            </form>

            <a href="/BN_SAC/index.php" class="btn btn-secondary mt-3">Volver al inicio</a>
        </div>
    </div>
</div>

</body>
</html>
