<?php
include "includes/header.php";
include "conexion.php";

$error = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombres = isset($_POST['nombres']) ? strtoupper(trim($_POST['nombres'])) : '';
    $apellidos = isset($_POST['apellidos']) ? strtoupper(trim($_POST['apellidos'])) : '';
    $dni = isset($_POST['dni']) ? trim($_POST['dni']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
    $estado = isset($_POST['estado']) ? trim($_POST['estado']) : 'activo';
    $fecha_ingreso = isset($_POST['fecha_ingreso']) ? trim($_POST['fecha_ingreso']) : '';
    $usuario = isset($_POST['usuario']) ? strtoupper(trim($_POST['usuario'])) : '';
    $clave = isset($_POST['clave']) ? trim($_POST['clave']) : '';
    $rol = isset($_POST['rol']) ? trim($_POST['rol']) : '';

    // -----------------------
    // VALIDACIONES EN SERVIDOR
    // -----------------------
    if ($nombres === '' || $apellidos === '' || $dni === '' || $usuario === '' || $clave === '') {
        $error = "Todos los campos obligatorios deben estar completos.";
    }
    elseif (!preg_match('/^[\p{L}\s]+$/u', $nombres)) {
        $error = "El nombre solo puede contener letras y espacios.";
    }
    elseif (!preg_match('/^[\p{L}\s]+$/u', $apellidos)) {
        $error = "El apellido solo puede contener letras y espacios.";
    }
    elseif (!ctype_digit($dni) || strlen($dni) !== 8) {
        $error = "El DNI debe contener exactamente 8 dígitos numéricos.";
    }
    elseif ($telefono !== '' && (!ctype_digit($telefono) || strlen($telefono) < 6 || strlen($telefono) > 9)) {
        $error = "El teléfono debe contener entre 6 y 9 dígitos numéricos.";
    }
    elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) && $correo !== '') {
        $error = "El correo electrónico no es válido.";
    }
    elseif (!preg_match('/^[A-Z0-9]+$/i', $usuario)) {
        $error = "El usuario solo puede contener letras y números (sin espacios).";
    }
    elseif (!in_array($rol, ['admin', 'usuario'])) {
        $error = "El rol seleccionado no es válido.";
    }
       else {
        // Validar correo solo si no está vacío
        if ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error = "❌ El correo electrónico no es válido.";
        }
        
        // Si no hay error de correo, validar duplicados
        if ($error === '') {
            $stmt = $conexion->prepare("SELECT id FROM personas WHERE dni = ? OR usuario = ? LIMIT 1");
            if ($stmt) {
                $stmt->bind_param("ss", $dni, $usuario);
                $stmt->execute();
                $res = $stmt->get_result();
                if ($res && $res->num_rows > 0) {
                    $error = "El DNI o el usuario ya están registrados.";
                }
                $stmt->close();
            }

            // Si no hay errores, insertar
            if ($error === '') {
                $clave_encriptada = sha1($clave);

                $sql = "INSERT INTO personas 
                        (nombres, apellidos, dni, telefono, correo, estado, fecha_ingreso, usuario, clave, rol) 
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

                $stmt = $conexion->prepare($sql);
                if ($stmt === false) {
                    $error = "Error al preparar la consulta: " . $conexion->error;
                } else {
                    $stmt->bind_param("ssssssssss", 
                        $nombres, $apellidos, $dni, $telefono, $correo, $estado, $fecha_ingreso, $usuario, $clave_encriptada, $rol
                    );
                    if ($stmt->execute()) {
                        echo "<div class='alert alert-success text-center'>✅ Persona registrada correctamente</div>";
                        // Limpiar variables después de éxito
                        $nombres = $apellidos = $dni = $telefono = $correo = $usuario = $clave = '';
                        $estado = 'activo';
                        $fecha_ingreso = '';
                        $rol = 'usuario';
                    } else {
                        $error = "❌ Error al guardar la persona: " . $stmt->error;
                    }
                    $stmt->close();
                }
            }
        }
    }

    if ($error !== '') {
        echo "<div class='alert alert-danger text-center'>❌ $error</div>";
    }
}

?>

<div class="container mt-4">
    <h2 class="mb-4">Registrar Usuario</h2>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Nuevo Usuario
        </div>
        <div class="card-body">
            <form method="POST" novalidate>
                <div class="row">


                  <div class="col-md-6 mb-3">
    <div id="mensaje-nombres" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten letras (A-Z) sin tildes ni ñ
    </div>
    
    <label class="form-label">Nombres</label>
   <input type="text" name="nombres" class="form-control" required 
       value="<?= isset($nombres) ? $nombres : '' ?>"
       oninput="
           this.value = this.value.toUpperCase();
           const mensaje = document.getElementById('mensaje-nombres');
           if (/[^A-Z\s]/.test(this.value)) {
               mensaje.style.display = 'block';
               this.value = this.value.replace(/[^A-Z\s]/g, '');
           } else {
               mensaje.style.display = 'none';
           }
       " 
       pattern='[A-Z\s]+' title='Solo letras en mayúsculas sin tildes ni ñ'>

         </div>


                    
                    <div class="col-md-6 mb-3">
    <div id="mensaje-apellidos" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten letras (A-Z) sin tildes ni ñ
    </div>
    <label class="form-label">Apellidos</label>
    <input type="text" name="apellidos" class="form-control" required
       value="<?= isset($apellidos) ? $apellidos : '' ?>"
       oninput="
           this.value = this.value.toUpperCase();
           const mensaje = document.getElementById('mensaje-apellidos');
           if (/[^A-Z\s]/.test(this.value)) {
               mensaje.style.display = 'block';
               this.value = this.value.replace(/[^A-Z\s]/g, '');
           } else {
               mensaje.style.display = 'none';
           }
       "
       pattern='[A-Z\s]+' title='Solo letras en mayúsculas sin tildes ni ñ'>

</div>

                </div>

                <div class="row">
                 <div class="col-md-4 mb-3">
    <div id="mensaje-dni" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten números (0-9)
    </div>
    <label class="form-label">DNI</label>
    <input type="text" name="dni" maxlength="8" class="form-control" required
       value="<?= isset($dni) ? $dni : '' ?>"
       pattern="[0-9]{8}" title="Debe tener 8 dígitos numéricos"
       oninput="
           const mensaje = document.getElementById('mensaje-dni');
           if (/[^0-9]/.test(this.value)) {
               mensaje.style.display = 'block';
               this.value = this.value.replace(/[^0-9]/g,'');
           } else {
               mensaje.style.display = 'none';
           }
           this.value = this.value.slice(0,8);
       ">

</div>


                    <div class="col-md-4 mb-3">

    <div id="mensaje-telefono" class="text-danger fw-bold" style="display:none;">
        ⚠️ Solo se permiten números (0-9)
    </div>
    <label class="form-label">Teléfono</label>
  <input type="text" name="telefono" class="form-control"
       value="<?= isset($telefono) ? $telefono : '' ?>"
       maxlength="9"
       oninput="
           const mensaje = document.getElementById('mensaje-telefono');
           if (/[^0-9]/.test(this.value)) {
               mensaje.style.display = 'block';
               this.value = this.value.replace(/[^0-9]/g,'');
           } else {
               mensaje.style.display = 'none';
           }
           this.value = this.value.slice(0,9);
       "
       pattern='[0-9]{9}' title='Debe tener exactamente 9 dígitos numéricos'>

</div>


                    <div class="col-md-4 mb-3">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control" 
       value="<?= isset($correo) ? $correo : '' ?>"
       title="Debe ser un correo válido">

                    </div>

                 </div>

                 <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select" required>
                      <option value="activo"   <?= (isset($estado) && $estado=='activo') ? 'selected' : '' ?>>ACTIVO</option>
                     <option value="inactivo" <?= (isset($estado) && $estado=='inactivo') ? 'selected' : '' ?>>INACTIVO</option>
                       </select>

                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Fecha de Ingreso</label>
                       <input type="date" name="fecha_ingreso" class="form-control"
                         value="<?= isset($fecha_ingreso) ? $fecha_ingreso : '' ?>" required>

                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Rol</label>
                       <select name="rol" class="form-select" required>
                        <option value="admin"   <?= (isset($rol) && $rol=='admin') ? 'selected' : '' ?>>Administrador</option>
                            <option value="usuario" <?= (isset($rol) && $rol=='usuario') ? 'selected' : '' ?>>Usuario</option>
                          </select>

                    </div>
                </div>

                         <div class="row">
                  
                           <div class="col-md-6 mb-3">
                           <div id="mensaje-usuario" class="text-danger fw-bold" style="display:none;">
                           ⚠️ Solo se permiten letras (A-Z)
                           </div>
                           <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" class="form-control" required
                                   value="<?= isset($usuario) ? $usuario : '' ?>"
                                  oninput="
                                 this.value = this.value.toUpperCase();
                                      const mensaje = document.getElementById('mensaje-usuario');
                                     if (/[^A-Z]/.test(this.value)) {
                                   mensaje.style.display = 'block';
                                     this.value = this.value.replace(/[^A-Z]/g,'');
                                    } else {
                                               mensaje.style.display = 'none';
                                            }
                                         " 
                                     pattern='[A-Z]+' title='Solo se permiten letras en mayúsculas'>

                              </div>


                         <div class="col-md-6 mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="password" name="clave" class="form-control" required minlength="4" 
                               title="Debe tener al menos 4 caracteres">
                    </div>
                </div>

                <button type="submit" class="btn btn-success">💾 Guardar</button>
                <a href="personas.php" class="btn btn-secondary">⬅ Volver</a>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
