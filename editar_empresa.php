<?php
include("conexion.php");
include("includes/header.php"); // Si tienes un header

// Obtener configuración actual de la empresa
$sql = "SELECT * FROM empresa_config ORDER BY id DESC LIMIT 1";
$result = $conexion->query($sql);
$config = $result->fetch_assoc();

// Procesar el formulario cuando se envía
if ($_POST) {
    $nombre = $_POST['nombre_empresa'];
    $ruc = $_POST['ruc'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];
    $direccion = $_POST['direccion'];
    
    if ($config) {
        // Actualizar configuración existente
        $sql = "UPDATE empresa_config SET nombre_empresa=?, ruc=?, telefono=?, email=?, direccion=? WHERE id=?";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssssi", $nombre, $ruc, $telefono, $email, $direccion, $config['id']);
    } else {
        // Insertar nueva configuración
        $sql = "INSERT INTO empresa_config (nombre_empresa, ruc, telefono, email, direccion) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conexion->prepare($sql);
        $stmt->bind_param("sssss", $nombre, $ruc, $telefono, $email, $direccion);
    }
    
    if ($stmt->execute()) {
        $mensaje = "Datos actualizados correctamente";
        // Recargar configuración actualizada
        $result = $conexion->query("SELECT * FROM empresa_config ORDER BY id DESC LIMIT 1");
        $config = $result->fetch_assoc();
    } else {
        $error = "Error al actualizar los datos";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Datos de Empresa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Editar Datos de la Empresa</h4>
                </div>
                <div class="card-body">
                    <?php if(isset($mensaje)): ?>
                        <div class="alert alert-success"><?= $mensaje ?></div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>
                    
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                               <div class="mb-3">

   

  <label class="form-label">Nombre Empresa</label>
<input id="nombre_empresa" type="text" class="form-control" name="nombre_empresa"
       value="<?= htmlspecialchars($config['nombre_empresa'] ?? 'Mi Empresa S.A.C.') ?>"
       pattern="[A-Za-zÁÉÍÓÚáéíóúÑñ .,&-]+"
       title="Solo se permiten letras, espacios y algunos signos (. , & -)"
       required>
</div>

<script>
document.getElementById('nombre_empresa').addEventListener('input', function () {
    // 1. Convertir a mayúsculas
    let text = this.value.toUpperCase();

    // 2. Eliminar caracteres no permitidos
    const cleaned = text.replace(/[^A-ZÁÉÍÓÚÑ\s\.\,&\-]/g, '');

    // 3. Actualizar valor si cambió
    if (this.value !== cleaned) {
        this.value = cleaned;
    } else {
        this.value = text; // Solo mayúsculas
    }
});
</script>





<div class="mb-3">
    <label class="form-label">RUC</label>
    <input id="ruc" type="text" class="form-control" name="ruc"
           value="<?= htmlspecialchars($config['ruc'] ?? '12345678901') ?>"
           maxlength="11"
           pattern="\d{11}"
           title="El RUC debe tener exactamente 11 números"
           required>
</div>

<script>
document.getElementById('ruc').addEventListener('input', function() {
    // Solo números
    this.value = this.value.replace(/[^0-9]/g, '');
    // Limitar a 11 dígitos
    if (this.value.length > 11) {
        this.value = this.value.slice(0, 11);
    }
});
</script>

                                
                                <div class="mb-3">
    <label class="form-label">Teléfono</label>
    <input id="telefono" type="text" class="form-control" name="telefono"
           value="<?= htmlspecialchars($config['telefono'] ?? '947009711') ?>"
           maxlength="9"
           pattern="\d{9}"
           title="El teléfono debe tener exactamente 9 números">
</div>

<script>
document.getElementById('telefono').addEventListener('input', function() {
    // Permitir solo números
    this.value = this.value.replace(/[^0-9]/g, '');

    // Limitar a 9 dígitos
    if (this.value.length > 9) {
        this.value = this.value.slice(0, 9);
    }
});
</script>

 </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?= htmlspecialchars($config['email'] ?? 'ventas@miempresa.com') ?>">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Dirección</label>
                                    <textarea class="form-control" name="direccion" rows="3"><?= htmlspecialchars($config['direccion'] ?? '') ?></textarea>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            <a href="index.php" class="btn btn-secondary">Volver al Inicio</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>