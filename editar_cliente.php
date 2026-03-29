<?php
include("conexion.php");

// Verificar que venga el id
if (!isset($_GET['id'])) {
    die("Error: No se proporcionó un ID de cliente.");
}

$id = intval($_GET['id']);

// Obtener datos del cliente
$sql = "SELECT * FROM clientes WHERE id = $id";
$resultado = $conexion->query($sql);

if ($resultado->num_rows == 0) {
    die("Error: Cliente no encontrado.");
}

$cliente = $resultado->fetch_assoc();

// Guardar cambios
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = trim($_POST['nombre']);
    $lugar_origen = trim($_POST['lugar_origen']);
    $telefono = trim($_POST['telefono']);
    $dni = isset($_POST['dni']) && $_POST['dni'] !== "" ? trim($_POST['dni']) : "0";
    $ruc = isset($_POST['ruc']) && $_POST['ruc'] !== "" ? trim($_POST['ruc']) : "0";
    $correo = trim($_POST['correo']); // 🔹 nuevo campo
    $estado = $_POST['estado'];

    // Validaciones en servidor
    if ($nombre === "" || $telefono === "") {
        echo "<div class='alert alert-danger'>El nombre y el celular son obligatorios.</div>";
    } elseif (!preg_match("/^[A-ZÁÉÍÓÚÜÑ\s]{1,50}$/u", strtoupper($nombre))) {
        echo "<div class='alert alert-danger'>El nombre solo puede contener letras, espacios y máximo 50 caracteres.</div>";
    } elseif (!preg_match("/^[0-9]{9}$/", $telefono)) {
        echo "<div class='alert alert-danger'>El celular debe tener exactamente 9 dígitos.</div>";
    } elseif ($dni !== "0" && !preg_match("/^[0-9]{8}$/", $dni)) {
        echo "<div class='alert alert-danger'>El DNI debe tener exactamente 8 dígitos.</div>";
    } elseif ($ruc !== "0" && !preg_match("/^[0-9]{11}$/", $ruc)) {
        echo "<div class='alert alert-danger'>El RUC debe tener exactamente 11 dígitos.</div>";
    } elseif ($correo !== "" && !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo "<div class='alert alert-danger'>El formato del correo no es válido.</div>";
    } else {
        // Actualizar cliente
        $sql_update = "UPDATE clientes SET 
            nombre = ?, 
            direccion = ?, 
            telefono = ?, 
            dni = ?, 
            ruc = ?, 
            correo = ?,  -- 🔹 nuevo campo
            estado = ?
            WHERE id = ?";

        $stmt = $conexion->prepare($sql_update);
        $stmt->bind_param("sssssssi", $nombre, $lugar_origen, $telefono, $dni, $ruc, $correo, $estado, $id);

        if ($stmt->execute()) {
            header("Location: clientes.php?msg=editado");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Error al actualizar: " . $stmt->error . "</div>";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
    <h2 class="mb-4">Editar Cliente</h2>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST" onsubmit="return validarFormulario();">

                <!-- NOMBRE -->
                <div class="mb-1">
                    <div id="mensaje-nombre" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo se permiten letras y espacios. Máximo 50 caracteres.
                    </div>
                    <label class="form-label">Nombre del cliente</label>
                    <input type="text" name="nombre" id="nombre" class="form-control" maxlength="50"
                        value="<?= htmlspecialchars($cliente['nombre']) ?>" required
                        oninput="
                            const msg = document.getElementById('mensaje-nombre');
                            if (/[^A-ZÁÉÍÓÚÜÑ\s]/i.test(this.value)) {
                                msg.style.display = 'block';
                            } else {
                                msg.style.display = 'none';
                            }
                            this.value = this.value.toUpperCase().replace(/[^A-ZÁÉÍÓÚÜÑ\s]/g, '').slice(0,50);
                        "
                        pattern="[A-ZÁÉÍÓÚÜÑ\s]{1,50}"
                        title="Solo letras en mayúsculas, sin números ni símbolos. Máximo 50 caracteres">
                </div>

                <!-- LUGAR DE ORIGEN -->
                <div class="mb-3">
                    <div id="mensaje-lugar" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo se permiten letras y espacios. Máximo 50 caracteres.
                    </div>
                    <label class="form-label">Lugar de origen</label>
                    <input type="text" name="lugar_origen" id="lugar_origen" class="form-control" maxlength="50"
                        value="<?= htmlspecialchars($cliente['direccion']) ?>"
                        oninput="
                            const msg = document.getElementById('mensaje-lugar');
                            if (/[^A-ZÁÉÍÓÚÜÑ\s]/i.test(this.value)) {
                                msg.style.display = 'block';
                            } else {
                                msg.style.display = 'none';
                            }
                            this.value = this.value.toUpperCase().replace(/[^A-ZÁÉÍÓÚÜÑ\s]/g, '').slice(0,50);
                        "
                        pattern='[A-ZÁÉÍÓÚÜÑ\s]{1,50}'
                        title='Solo letras en mayúsculas, sin números ni símbolos. Máximo 50 caracteres'>
                </div>

                <!-- CORREO -->
                <div class="mb-3">
                    <div id="mensaje-correo" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Ingrese un correo electrónico válido (ejemplo@dominio.com)
                    </div>
                    <label class="form-label">Correo electrónico</label>
                    <input type="email" name="correo" id="correo" class="form-control" maxlength="80"
                        value="<?= htmlspecialchars($cliente['correo'] ?? '') ?>"
                        oninput="
                            const msg = document.getElementById('mensaje-correo');
                            msg.style.display = this.value && !/^[^@]+@[^@]+\.[a-zA-Z]{2,}$/.test(this.value) ? 'block' : 'none';
                        "
                        placeholder="ejemplo@correo.com">
                </div>

                <!-- DNI -->
                <div class="mb-3">
                    <div id="mensaje-dni" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo números, exactamente 8 dígitos.
                    </div>
                    <label class="form-label">DNI (para boleta)</label>
                    <input type="text" name="dni" id="dni" class="form-control" maxlength="8"
                        value="<?= $cliente['dni'] != '0' ? htmlspecialchars($cliente['dni']) : '' ?>"
                        oninput="
                            this.value = this.value.replace(/[^0-9]/g,'').slice(0,8);
                            const msg = document.getElementById('mensaje-dni');
                            msg.style.display = (this.value.length>0 && this.value.length<8)?'block':'none';
                        "
                        pattern='[0-9]{8}' title='Debe contener exactamente 8 números'>
                </div>

                <!-- RUC -->
                <div class="mb-3">
                    <div id="mensaje-ruc" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo números, exactamente 11 dígitos.
                    </div>
                    <label class="form-label">RUC (para factura)</label>
                    <input type="text" name="ruc" id="ruc" class="form-control" maxlength="11"
                        value="<?= $cliente['ruc'] != '0' ? htmlspecialchars($cliente['ruc']) : '' ?>"
                        oninput="
                            this.value = this.value.replace(/[^0-9]/g,'').slice(0,11);
                            const msg = document.getElementById('mensaje-ruc');
                            msg.style.display = (this.value.length>0 && this.value.length<11)?'block':'none';
                        "
                        pattern='[0-9]{11}' title='Debe contener exactamente 11 números'>
                </div>

                <!-- TELÉFONO -->
                <div class="mb-3">
                    <div id="mensaje-telefono" class="text-danger fw-bold" style="display:none;">
                        ⚠️ Solo números, exactamente 9 dígitos.
                    </div>
                    <label class="form-label">Número de celular</label>
                    <input type="text" name="telefono" id="telefono" class="form-control" maxlength="9"
                        value="<?= htmlspecialchars($cliente['telefono']) ?>" required
                        oninput="
                            this.value = this.value.replace(/[^0-9]/g,'').slice(0,9);
                            const msg = document.getElementById('mensaje-telefono');
                            msg.style.display = (this.value.length>0 && this.value.length<9)?'block':'none';
                        "
                        pattern='[0-9]{9}' title='Debe contener exactamente 9 números'>
                </div>

                <!-- ESTADO -->
                <div class="mb-3">
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="activo" <?= $cliente['estado'] == "activo" ? "selected" : "" ?>>Activo</option>
                        <option value="inactivo" <?= $cliente['estado'] == "inactivo" ? "selected" : "" ?>>Inactivo</option>
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="clientes.php" class="btn btn-secondary">Volver</a>
                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                </div>

            </form>
        </div>
    </div>
</div>

<script>
function validarFormulario() {
    const nombre = document.getElementById("nombre").value.trim();
    const telefono = document.getElementById("telefono").value.trim();
    const dni = document.getElementById("dni").value.trim();
    const ruc = document.getElementById("ruc").value.trim();
    const correo = document.getElementById("correo").value.trim();

    const regexNombre = /^[A-ZÁÉÍÓÚÜÑ\s]{1,50}$/;
    const regexTelefono = /^[0-9]{9}$/;
    const regexDNI = /^[0-9]{8}$/;
    const regexRUC = /^[0-9]{11}$/;
    const regexCorreo = /^[^@]+@[^@]+\.[a-zA-Z]{2,}$/;

    if (!regexNombre.test(nombre)) {
        alert("El nombre solo puede contener letras y espacios en mayúscula. Máximo 50 caracteres.");
        return false;
    }
    if (!regexTelefono.test(telefono)) {
        alert("El celular debe tener exactamente 9 dígitos numéricos.");
        return false;
    }
    if (dni !== "" && !regexDNI.test(dni)) {
        alert("El DNI debe tener exactamente 8 dígitos numéricos.");
        return false;
    }
    if (ruc !== "" && !regexRUC.test(ruc)) {
        alert("El RUC debe tener exactamente 11 dígitos numéricos.");
        return false;
    }
    if (correo !== "" && !regexCorreo.test(correo)) {
        alert("El formato del correo electrónico no es válido.");
        return false;
    }
    return true;
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
