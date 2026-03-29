<?php
include "includes/header.php";
// VERIFICAR QUE SEA ADMINISTRADOR
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}
include "conexion.php";

// Detectar página actual para el sidebar
$pagina_actual = basename($_SERVER['PHP_SELF']);

// Procesar formulario de nuevo movimiento
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['guardar'])) {
    $tipo = $_POST['tipo'];
    $monto = $_POST['monto'];
    $descripcion = $_POST['descripcion'];
    $usuario = $_SESSION['usuario']; // usuario logueado

    $sql = "INSERT INTO caja (tipo, monto, descripcion, usuario) VALUES (?, ?, ?, ?)";
    $stmt = $conexion->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("sdss", $tipo, $monto, $descripcion, $usuario);
        $stmt->execute();
        echo "<div class='alert alert-success text-center'>Movimiento registrado correctamente</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error: " . $conexion->error . "</div>";
    }
}

// Eliminar movimiento
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM caja WHERE id = $id");
    echo "<div class='alert alert-warning text-center'>Movimiento eliminado</div>";
}

// Consultar movimientos
$res = $conexion->query("SELECT * FROM caja ORDER BY fecha DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
   
    <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 230px;
            background-color: #212529;
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px 15px;
        }
        .sidebar h4 {
            color: #0dcaf0;
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 10px 12px;
            border-radius: 8px;
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        .sidebar a:hover, .sidebar a.active {
            background-color: #b28f5fff;
            color: white;
        }
        .logout {
            background-color: #dc3545;
            text-align: center;
            margin-top: auto;
        }
        .container {
            flex-grow: 1;
            padding: 25px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>BN SAC</h4>
 <div class="user">👤 <?= $_SESSION['usuario'] ?></div>


    <a href="index.php" class="<?= $pagina_actual == 'index.php' ? 'active' : '' ?>"><i class="bi bi-house"></i> Inicio</a>
    <a href="ventas.php" class="<?= $pagina_actual == 'ventas.php' ? 'active' : '' ?>"><i class="bi bi-cart-check"></i> Ventas</a>
    <a href="productos.php" class="<?= $pagina_actual == 'productos.php' ? 'active' : '' ?>"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="clientes.php" class="<?= $pagina_actual == 'clientes.php' ? 'active' : '' ?>"><i class="bi bi-people"></i> Clientes</a>
    <a href="caja.php" class="<?= $pagina_actual == 'caja.php' ? 'active' : '' ?>"><i class="bi bi-cash-coin"></i> Caja</a>
<?php if ($_SESSION['rol'] === 'admin'): ?>
    <a href="personas.php" class="<?= $pagina_actual == 'personas.php' ? 'active' : '' ?>">
        <i class="bi bi-person-lines-fill"></i> Personas
    </a>
<?php endif; ?>
    <a href="reportes.php" class="<?= $pagina_actual=='reportes.php'?'active':'' ?>"><i class="bi bi-journal-text"></i> Reportes</a>

    <a href="logout.php" class="logout text-white"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>

<div class="container mt-4">
    <h2 class="mb-4">Registro de Caja</h2>
    <a href="index.php" class="btn btn-secondary mb-3">⬅ Volver a inicio</a>

    <div class="row">
        <!-- Formulario -->
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-header bg-warning text-white">Registrar Movimiento</div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Tipo de Movimiento</label>
                            <select name="tipo" class="form-select" required>
                                <option value="">-- Seleccione --</option>
                                <option value="ingreso">Ingreso</option>
                                <option value="egreso">Egreso</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Monto (S/)</label>
                            <input type="number" step="0.01" name="monto" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <div id="mensaje-descripcion" class="text-danger fw-bold" style="display:none;">⚠️ Sin tildes ni Ñ</div>
                            <label class="form-label">Descripción</label>
                            <textarea name="descripcion" class="form-control" rows="2" required maxlength="100"
                                oninput="
                                    this.value = this.value.toUpperCase().slice(0,100);
                                    const mensaje = document.getElementById('mensaje-descripcion');
                                    if (/[^A-Z0-9\s]/.test(this.value)) {
                                        mensaje.style.display = 'block';
                                        this.value = this.value.replace(/[^A-Z0-9\s]/g, '');
                                    } else {
                                        mensaje.style.display = 'none';
                                    }"
                                pattern='[A-Z0-9\s]{1,100}'
                                title='Solo letras mayúsculas, números y espacios, sin tildes ni ñ (máx. 100 caracteres)'></textarea>
                        </div>

                        <button type="submit" name="guardar" class="btn btn-success w-100">💾 Guardar</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de movimientos -->
        <div class="col-md-7">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">Movimientos de Caja</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped table-sm align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Fecha</th>
                                <th>Tipo</th>
                                <th>Monto</th>
                                <th>Descripción</th>
                                <th>Usuario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if ($res && $res->num_rows > 0): ?>
                            <?php while ($row = $res->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['id'] ?></td>
                                    <td><?= $row['fecha'] ?></td>
                                    <td><?= ucfirst($row['tipo']) ?></td>
                                    <td>S/ <?= number_format($row['monto'], 2) ?></td>
                                    <td><?= htmlspecialchars($row['descripcion']) ?></td>
                                    <td><?= $row['usuario'] ?></td>
                                    <td>
                                        <a href="editar_caja.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏️</a>
                                        <a href="caja.php?eliminar=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro de eliminar este movimiento?')">🗑</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="7" class="text-center">No hay movimientos registrados</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
