<?php
include "includes/header.php";
include "conexion.php";

if (!isset($_GET['id'])) {
    die("⚠ ID no especificado.");
}

$id = intval($_GET['id']);
$result = $conexion->query("SELECT * FROM personas WHERE id = $id");

if ($result->num_rows == 0) {
    die("⚠ Persona no encontrada.");
}

$persona = $result->fetch_assoc();

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombres = isset($_POST['nombres']) ? strtoupper(trim($_POST['nombres'])) : '';
    $apellidos = isset($_POST['apellidos']) ? strtoupper(trim($_POST['apellidos'])) : '';
    $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $estado = isset($_POST['estado']) ? trim($_POST['estado']) : '';
    $fecha_ingreso = isset($_POST['fecha_ingreso']) ? trim($_POST['fecha_ingreso']) : null;
    $usuario = isset($_POST['usuario']) ? strtoupper(trim($_POST['usuario'])) : '';
    $rol = isset($_POST['rol']) ? trim($_POST['rol']) : '';

    // 🔥 USAR SHA1 para coincidir con login.php
    $clave_nueva = isset($_POST['clave']) && $_POST['clave'] !== '' ? sha1($_POST['clave']) : null;

    if ($clave_nueva !== null) {
        // Actualizar incluyendo clave
        $sql = "UPDATE personas SET 
                nombres=?, apellidos=?, dni=?, telefono=?, correo=?, estado=?, fecha_ingreso=?, usuario=?, rol=?, clave=?
                WHERE id=?";
        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("ssssssssssi", 
            $nombres, $apellidos, $dni, $telefono, $correo, $estado, $fecha_ingreso, $usuario, $rol, $clave_nueva, $id
        );

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>✅ Persona actualizada correctamente (contraseña actualizada)</div>";
            $persona['usuario'] = $usuario; // 🔥 ACTUALIZA EL VALOR MOSTRADO
        } else {
            echo "<div class='alert alert-danger text-center'>❌ Error al ejecutar: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();

    } else {

        // Actualizar sin clave
        $sql = "UPDATE personas SET 
                nombres=?, apellidos=?, dni=?, telefono=?, correo=?, estado=?, fecha_ingreso=?, usuario=?, rol=?
                WHERE id=?";
        $stmt = $conexion->prepare($sql);

        $stmt->bind_param("sssssssssi", 
            $nombres, $apellidos, $dni, $telefono, $correo, $estado, $fecha_ingreso, $usuario, $rol, $id
        );

        if ($stmt->execute()) {
            echo "<div class='alert alert-success text-center'>✅ Persona actualizada correctamente</div>";
            $persona['usuario'] = $usuario; // 🔥 ACTUALIZA EL VALOR MOSTRADO
        } else {
            echo "<div class='alert alert-danger text-center'>❌ Error al ejecutar: " . htmlspecialchars($stmt->error) . "</div>";
        }
        $stmt->close();
    }
}
?>



<div class="container mt-4">
    <h2>Editar Persona</h2>
    <div class="card shadow">
        <div class="card-body">
            <form method="POST">
                <div class="row">

                    <div class="col-md-6 mb-3">
    <div id="mensaje-nombres" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten letras (A-Z) sin tildes ni ñ
    </div>
    <label class="form-label">Nombres</label>
    <input type="text" name="nombres" class="form-control" 
           value="<?= htmlspecialchars($persona['nombres']) ?>" 
           required maxlength="50"
           oninput="
               this.value = this.value.toUpperCase().slice(0,50);
               const mensaje = document.getElementById('mensaje-nombres');
               if (/[^A-Z\s]/.test(this.value)) {
                   mensaje.style.display = 'block';
                   this.value = this.value.replace(/[^A-Z\s]/g, '');
               } else {
                   mensaje.style.display = 'none';
               }
           " 
           pattern='[A-Z\s]{1,50}' 
           title='Solo letras en mayúsculas sin tildes ni ñ (máx. 50 caracteres)'>
</div>

<div class="col-md-6 mb-3">
    <div id="mensaje-apellidos" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten letras (A-Z) sin tildes ni ñ
    </div>
    <label class="form-label">Apellidos</label>
    <input type="text" name="apellidos" class="form-control" 
           value="<?= htmlspecialchars($persona['apellidos']) ?>" 
           required maxlength="50"
           oninput="
               this.value = this.value.toUpperCase().slice(0,50);
               const mensaje = document.getElementById('mensaje-apellidos');
               if (/[^A-Z\s]/.test(this.value)) {
                   mensaje.style.display = 'block';
                   this.value = this.value.replace(/[^A-Z\s]/g, '');
               } else {
                   mensaje.style.display = 'none';
               }
           " 
           pattern='[A-Z\s]{1,50}' 
           title='Solo letras en mayúsculas sin tildes ni ñ (máx. 50 caracteres)'>
</div>


                </div>
                <div class="row">

                    <div class="col-md-4 mb-3">
    <div id="mensaje-dni" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten números (0–9)
    </div>
    <label class="form-label">DNI</label>
    <input type="text" name="dni" class="form-control"
           value="<?= htmlspecialchars($persona['dni']) ?>"
           required maxlength="8"
           oninput="
               const mensaje = document.getElementById('mensaje-dni');
               if (/[^0-9]/.test(this.value)) {
                   mensaje.style.display = 'block';
                   this.value = this.value.replace(/[^0-9]/g, '');
               } else {
                   mensaje.style.display = 'none';
               }
               this.value = this.value.slice(0,8);
           "
           pattern='[0-9]{8}'
           title='Solo se permiten números (máximo 8 dígitos)'>
</div>


                   <div class="col-md-4 mb-3">
    <div id="mensaje-telefono" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten números (0–9)
    </div>
    <label class="form-label">Teléfono</label>
    <input type="text" name="telefono" class="form-control"
           value="<?= htmlspecialchars($persona['telefono']) ?>"
           maxlength="9"
           oninput="
               const mensaje = document.getElementById('mensaje-telefono');
               if (/[^0-9]/.test(this.value)) {
                   mensaje.style.display = 'block';
                   this.value = this.value.replace(/[^0-9]/g, '');
               } else {
                   mensaje.style.display = 'none';
               }
               this.value = this.value.slice(0,9);
           "
           pattern='[0-9]{6,9}'
           title='Solo se permiten números (entre 6 y 9 dígitos)'>
</div>


                    <div class="col-md-4 mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" value="<?= $persona['correo'] ?>">
                    </div>

                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="activo" <?= $persona['estado']=="activo" ? "selected" : "" ?>>Activo</option>
                            <option value="inactivo" <?= $persona['estado']=="inactivo" ? "selected" : "" ?>>Inactivo</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Fecha de Ingreso</label>
                        <input type="date" name="fecha_ingreso" class="form-control" value="<?= $persona['fecha_ingreso'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Rol</label>
                        <select name="rol" class="form-select">
                            <option value="admin" <?= $persona['rol']=="admin" ? "selected" : "" ?>>Administrador</option>
                            <option value="usuario" <?= $persona['rol']=="usuario" ? "selected" : "" ?>>usuario</option>
                        </select>
                    </div>
                </div>
                <div class="row">

                    <div class="col-md-6 mb-3">
    <div id="mensaje-usuario" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten letras (A-Z) sin tildes ni ñ
    </div>
    <label class="form-label">Usuario</label>
    <input type="text" name="usuario" class="form-control" 
           value="<?= htmlspecialchars($persona['usuario']) ?>" 
           required maxlength="30"
           oninput="
               this.value = this.value.toUpperCase().slice(0,30);
               const mensaje = document.getElementById('mensaje-usuario');
               if (/[^A-Z]/.test(this.value)) {
                   mensaje.style.display = 'block';
                   this.value = this.value.replace(/[^A-Z]/g, '');
               } else {
                   mensaje.style.display = 'none';
               }
           " 
           pattern='[A-Z]{1,30}' 
           title='Solo letras en mayúsculas sin tildes ni ñ (máx. 30 caracteres)'>
</div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nueva Contraseña (opcional)</label>
                        <input type="password" name="clave" class="form-control" placeholder="Dejar en blanco si no desea cambiar la contraseña">
                    </div>
                </div>
                <button type="submit" class="btn btn-success">💾 Guardar Cambios</button>
                <a href="personas.php" class="btn btn-secondary">⬅ Volver</a>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
