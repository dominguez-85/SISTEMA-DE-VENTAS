<?php
include("conexion.php");

// Asegúrate de esto está antes de imprimir HTML
session_start();
$rol     = $_SESSION['rol'] ?? '';
$usuario = $_SESSION['usuario'] ?? 'Usuario';

// Mensaje de operación
$msg = "";
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === "registrado") {
        $msg = "Cliente registrado con éxito.";
    } elseif ($_GET['msg'] === "editado") {
        $msg = "Cliente editado con éxito.";
    } elseif ($_GET['msg'] === "eliminado") {
        $msg = "Cliente eliminado con éxito.";
    }
}

// Obtener clientes de la BD (👉 se agregó campo correo)
$sql = "SELECT id, nombre, direccion AS lugar_origen, telefono, correo, estado, dni, ruc FROM clientes ORDER BY id DESC";
$resultado = $conexion->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Clientes</title>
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
<body class="bg-light">

<!-- Menú lateral actualizado -->
<div class="sidebar">
    <h4>BN SAC</h4>
  <div class="user mb-3">👤 <?= htmlspecialchars($usuario) ?></div>


    <a href="index.php"><i class="bi bi-house"></i> Inicio</a>
    <a href="ventas.php"><i class="bi bi-cart-check"></i> Ventas</a>
    <a href="productos.php"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="clientes.php" class="active"><i class="bi bi-people"></i> Clientes</a>
    <a href="caja.php"><i class="bi bi-cash-coin"></i> Caja</a><?php if ($rol === 'admin'): ?>
    <a href="personas.php"><i class="bi bi-person-lines-fill"></i> Personas</a>
<?php endif; ?>

    <a href="reportes.php" class="<?= $pagina_actual=='reportes.php'?'active':'' ?>"><i class="bi bi-journal-text"></i> Reportes</a>

    <a href="logout.php" class="logout text-white"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>

<div class="container mt-4">
    <h2 class="mb-4">Listado de Clientes</h2>

    <?php if ($msg !== ""): ?>
        <div class="alert alert-success"><?php echo $msg; ?></div>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-3">
        <div>
            <a href="registrar_cliente.php" class="btn btn-success">+ Nuevo Cliente</a>
            <a href="index.php" class="btn btn-secondary">Volver a inicio</a>
            <a href="ventas.php" class="btn btn-secondary">Vender</a>
        </div>
        <div>
            <a href="exportar_clientes_excel.php" class="btn btn-outline-success">📊 Exportar Excel</a>
            <a href="exportar_clientes_word.php" class="btn btn-outline-primary">📄 Exportar Word</a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <!-- ✔ DIV corregido: AHORA ESTA FUERA DE LA TABLA -->
            <div class="mb-3">
            <input type="text" id="buscar" class="form-control" placeholder="Buscar cliente por DNI">
            </div>

            <div id="tabla_clientes">

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Lugar de origen</th>
                            <th>Celular</th>
                            <th>Correo</th>
                            <th>DNI</th>
                            <th>RUC</th>
                            <th>Estado</th>
                            <th>Opciones</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($resultado && $resultado->num_rows > 0): ?>

                    <?php while ($fila = $resultado->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $fila['id']; ?></td>
                            <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($fila['lugar_origen']); ?></td>
                            <td><?php echo htmlspecialchars($fila['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($fila['correo']); ?></td>
                            <td><?php echo ($fila['dni'] === "0" || $fila['dni'] === null) ? "" : htmlspecialchars($fila['dni']); ?></td>
                            <td><?php echo ($fila['ruc'] === "0" || $fila['ruc'] === null) ? "" : htmlspecialchars($fila['ruc']); ?></td>
                            <td>
                                <?php if ($fila['estado'] === "activo"): ?>
                                    <span class="badge bg-success">Activo</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Inactivo</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="editar_cliente.php?id=<?php echo $fila['id']; ?>" class="btn btn-primary btn-sm">Editar</a>
                                <a href="eliminar_cliente.php?id=<?php echo $fila['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este cliente?');">Eliminar</a>
                                <button class="btn btn-info btn-sm"
                                    data-bs-toggle="modal"
                                    data-bs-target="#historialModal"
                                    onclick="cargarHistorial(<?php echo $fila['id']; ?>, '<?php echo addslashes($fila['nombre']); ?>')">
                                    Historial
                                </button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center">No hay clientes registrados.</td>
                    </tr>
                <?php endif; ?>
                </tbody>
                </table>
            </div>

            </div> <!-- cierre del div corregido -->

        </div>
    </div>
</div>

<!-- Modal Historial -->
<div class="modal fade" id="historialModal" tabindex="-1" aria-labelledby="historialLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-info text-white">
        <h5 class="modal-title" id="historialLabel">Historial de cliente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <ul class="nav nav-tabs" id="historialTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" id="resumen-tab" data-bs-toggle="tab" data-bs-target="#resumen" type="button" role="tab">Resumen</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" id="contado-tab" data-bs-toggle="tab" data-bs-target="#contado" type="button" role="tab">Ventas al contado</button>
          </li>
        </ul>

        <div class="tab-content mt-3">
          <div class="tab-pane fade show active" id="resumen" role="tabpanel"></div>
          <div class="tab-pane fade" id="contado" role="tabpanel"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function cargarHistorial(idCliente, nombreCliente) {
    document.getElementById("historialLabel").innerText = "Historial de " + nombreCliente;

    document.getElementById("resumen").innerHTML = "<p>Cargando resumen...</p>";
    document.getElementById("contado").innerHTML = "<p>Cargando ventas...</p>";

    fetch("cargar_historial.php?id=" + encodeURIComponent(idCliente))
        .then(res => res.json())
        .then(data => {
            if (!data.ok) {
                document.getElementById("resumen").innerHTML = "<p>No se pudo cargar el historial.</p>";
                return;
            }

            const resumen = data.resumen;
            const ventas = data.ventas;

            document.getElementById("resumen").innerHTML = `
                <p><strong>${resumen.total_ventas || 0}</strong> ventas registradas</p>
                <p>Total comprado: <strong>S/ ${(parseFloat(resumen.monto_total) || 0).toFixed(2)}</strong></p>
            `;

            if (!ventas || ventas.length === 0) {
                document.getElementById("contado").innerHTML = "<p>Sin ventas registradas.</p>";
            } else {
                let html = "<table class='table table-bordered table-sm'><thead><tr><th>Fecha</th><th>Comprobante</th><th>Pago</th><th>Total (S/)</th></tr></thead><tbody>";
                ventas.forEach(v => {
                    html += `<tr>
                        <td>${v.fecha}</td>
                        <td>${v.tipo_comprobante}</td>
                        <td>${v.tipo_pago}</td>
                        <td class='text-end'>${parseFloat(v.total).toFixed(2)}</td>
                    </tr>`;
                });
                html += "</tbody></table>";
                document.getElementById("contado").innerHTML = html;
            }
        })
        .catch(err => {
            console.error("Error al cargar historial", err);
            document.getElementById("resumen").innerHTML = "<p>Error al cargar historial.</p>";
        });
}
</script>
<script>
document.getElementById("buscar").addEventListener("keyup", function() {
    let q = this.value;

    fetch("buscar_clientes.php?q=" + encodeURIComponent(q))
        .then(res => res.text())
        .then(html => {
            document.querySelector("#tabla_clientes tbody").innerHTML = html;
        })
        .catch(err => console.error("Error buscando clientes:", err));
});
</script>

</body>
</html>
