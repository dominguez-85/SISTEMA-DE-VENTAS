<?php
// Si no existe el mensaje, usamos uno genérico
$mensaje_error = isset($resultado["msg"]) ? $resultado["msg"] : "Ocurrió un error inesperado.";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Error en la Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg">
                <div class="card-header text-center bg-danger text-white">
                    <h4>Error en la Venta</h4>
                </div>

                <div class="card-body text-center">
                    <div class="alert alert-danger">
                        ❌ <?= htmlspecialchars($mensaje_error) ?>
                    </div>
                </div>

                <div class="card-footer text-center">
                    <a href="ventas.php" class="btn btn-primary">Intentar otra vez</a>
                    <a href="/BN_SAC/index.php" class="btn btn-secondary">Volver al inicio</a>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>
