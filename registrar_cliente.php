<?php
// registrar_cliente.php
include("conexion.php");

$error = "";

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
    $lugar_origen = isset($_POST['lugar_origen']) ? trim($_POST['lugar_origen']) : '';
    $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
    $correo = isset($_POST['correo']) ? trim($_POST['correo']) : ''; // 🔹 Nuevo campo correo
    $estado = isset($_POST['estado']) ? trim($_POST['estado']) : 'activo';

    $dni = isset($_POST['dni']) && $_POST['dni'] !== '' ? trim($_POST['dni']) : '0';
    $ruc = isset($_POST['ruc']) && $_POST['ruc'] !== '' ? trim($_POST['ruc']) : '0';

    // Validaciones en servidor
    if ($nombre === '' || $telefono === '') {
        $error = "El nombre y el número de celular son obligatorios.";
    } elseif (!preg_match('/^[A-Z\s]{1,50}$/', strtoupper($nombre))) {
        $error = "El nombre solo puede contener letras mayúsculas sin tildes ni ñ (máx. 50 caracteres).";
    } elseif (!ctype_digit($telefono) || strlen($telefono) !== 9) {
        $error = "El celular debe contener exactamente 9 dígitos numéricos.";
    } elseif ($dni !== '0' && (!ctype_digit($dni) || strlen($dni) !== 8)) {
        $error = "El DNI debe tener exactamente 8 dígitos numéricos.";
    } elseif ($ruc !== '0' && (!ctype_digit($ruc) || strlen($ruc) !== 11)) {
        $error = "El RUC debe tener exactamente 11 dígitos numéricos.";
    } elseif ($correo !== '' && !filter_var($correo, FILTER_VALIDATE_EMAIL)) { // 🔹 Validar formato correo
        $error = "El correo electrónico no tiene un formato válido.";
    } else {
        // Verificar duplicados
        $stmt = $conexion->prepare("SELECT id FROM clientes WHERE telefono = ? LIMIT 1");
        $stmt->bind_param("s", $telefono);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $error = "El número de celular ya está registrado.";
        }
        $stmt->close();

        if ($error === '' && $dni !== '0') {
            $stmt = $conexion->prepare("SELECT id FROM clientes WHERE dni = ? LIMIT 1");
            $stmt->bind_param("s", $dni);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows > 0) {
                $error = "El DNI ya está registrado.";
            }
            $stmt->close();
        }

        if ($error === '' && $ruc !== '0') {
            $stmt = $conexion->prepare("SELECT id FROM clientes WHERE ruc = ? LIMIT 1");
            $stmt->bind_param("s", $ruc);
            $stmt->execute();
            $res = $stmt->get_result();
            if ($res && $res->num_rows > 0) {
                $error = "El RUC ya está registrado.";
            }
            $stmt->close();
        }

        // Insertar si no hay errores
        if ($error === '') {
            // 🔹 Agregar correo en la consulta
            $stmt = $conexion->prepare("INSERT INTO clientes (dni, ruc, nombre, direccion, telefono, correo, estado) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $dni, $ruc, strtoupper($nombre), strtoupper($lugar_origen), $telefono, $correo, $estado);
            if ($stmt->execute()) {
                header("Location: clientes.php?msg=registrado");
                exit();
            } else {
                $error = "Error al guardar el cliente: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registrar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Registrar Cliente</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm">
        <div class="card-body">
            <form method="post" action="" novalidate>

                <!-- Nombre -->
                <div class="mb-3">
                    <div id="mensaje-nombre" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo letras (A-Z), sin tildes ni ñ, máximo 50 caracteres.
                    </div>
                    <label for="nombre" class="form-label">Nombre o razón social</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" required maxlength="50"
                           value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>"
                           oninput="
                               this.value = this.value.toUpperCase().slice(0,50);
                               const msg = document.getElementById('mensaje-nombre');
                               if (/[^A-Z\s]/.test(this.value)) {
                                   msg.style.display = 'block';
                                   this.value = this.value.replace(/[^A-Z\s]/g, '');
                               } else {
                                   msg.style.display = 'none';
                               }
                           "
                           pattern='[A-Z\s]{1,50}'
                           title='Solo letras mayúsculas sin tildes ni ñ (máx. 50 caracteres)'>
                </div>

                <!-- Lugar de origen -->
                <div class="mb-3">
                    <div id="mensaje-lugar" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo letras (A-Z), sin tildes ni ñ, máximo 50 caracteres.
                    </div>
                    <label for="lugar_origen" class="form-label">Lugar de origen</label>
                    <input type="text" id="lugar_origen" name="lugar_origen" class="form-control" maxlength="50"
                           value="<?php echo isset($lugar_origen) ? htmlspecialchars($lugar_origen) : ''; ?>"
                           oninput="
                               this.value = this.value.toUpperCase().slice(0,50);
                               const msg = document.getElementById('mensaje-lugar');
                               if (/[^A-Z\s]/.test(this.value)) {
                                   msg.style.display = 'block';
                                   this.value = this.value.replace(/[^A-Z\s]/g, '');
                               } else {
                                   msg.style.display = 'none';
                               }
                           "
                           pattern='[A-Z\s]{0,50}'
                           title='Solo letras mayúsculas sin tildes ni ñ (máx. 50 caracteres)'>
                </div>

                <!-- DNI -->
                <div class="mb-3">
                    <div id="mensaje-dni" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo se permiten números (0-9), exactamente 8 dígitos.
                    </div>
                    <label for="dni" class="form-label">DNI (para boleta)</label>
                    <input type="text" id="dni" name="dni" class="form-control" maxlength="8"
                           value="<?php echo (isset($dni) && $dni !== '0') ? htmlspecialchars($dni) : ''; ?>"
                           oninput="
                               const msg = document.getElementById('mensaje-dni');
                               if (/[^0-9]/.test(this.value)) {
                                   msg.style.display = 'block';
                                   this.value = this.value.replace(/[^0-9]/g, '');
                               } else {
                                   msg.style.display = (this.value.length > 0 && this.value.length < 8) ? 'block' : 'none';
                               }
                               this.value = this.value.slice(0,8);
                           "
                           pattern='[0-9]{8}' title='Debe contener exactamente 8 números'>
                </div>

                <!-- RUC -->
                <div class="mb-3">
                    <div id="mensaje-ruc" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo se permiten números (0-9), exactamente 11 dígitos.
                    </div>
                    <label for="ruc" class="form-label">RUC (para factura)</label>
                    <input type="text" id="ruc" name="ruc" class="form-control" maxlength="11"
                           value="<?php echo (isset($ruc) && $ruc !== '0') ? htmlspecialchars($ruc) : ''; ?>"
                           oninput="
                               const msg = document.getElementById('mensaje-ruc');
                               if (/[^0-9]/.test(this.value)) {
                                   msg.style.display = 'block';
                                   this.value = this.value.replace(/[^0-9]/g, '');
                               } else {
                                   msg.style.display = 'none';
                               }
                               this.value = this.value.slice(0,11);
                           "
                           pattern='[0-9]{11}' title='Debe contener exactamente 11 números'>
                </div>

                <!-- Teléfono -->
                <div class="mb-3">
                    <div id="mensaje-telefono" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo se permiten números (0-9).
                    </div>
                    <label for="telefono" class="form-label">Número de celular</label>
                    <input type="text" id="telefono" name="telefono" class="form-control" maxlength="9" required
                           value="<?php echo isset($telefono) ? htmlspecialchars($telefono) : ''; ?>"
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
                           pattern='[0-9]{9}' title='Debe contener exactamente 9 números'>
                </div>

                <!-- 🔹 Correo electrónico -->
                <div class="mb-3">
                    <label for="correo" class="form-label">Correo electrónico</label>
                    <input type="email" id="correo" name="correo" class="form-control" maxlength="100"
                           placeholder="ejemplo@correo.com"
                           value="<?php echo isset($correo) ? htmlspecialchars($correo) : ''; ?>"
                           title="Ingrese un correo electrónico válido (ejemplo@correo.com)">
                </div>

                <!-- Estado -->
                <div class="mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select id="estado" name="estado" class="form-select">
                        <option value="activo" <?php echo (isset($estado) && $estado === 'activo') ? 'selected' : ''; ?>>Activo</option>
                        <option value="inactivo" <?php echo (isset($estado) && $estado === 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="clientes.php" class="btn btn-secondary">Volver</a>
                    <button type="submit" class="btn btn-success">Registrar cliente</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
