<?php
// ventas.php
include("conexion.php");
session_start();

$rol = $_SESSION['rol'] ?? 'usuario';  // Si no existe, asumimos usuario normal

$pagina_actual = "ventas.php";

// Obtener clientes
$clientes = $conexion->query("SELECT id, nombre, estado FROM clientes WHERE estado = 'activo' ORDER BY nombre ASC");

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva Venta - POS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
        #sugerencias {
        font-size: 1.1rem;
        font-weight: bold;
    }

    .sugerencia-item {
        padding: 8px 12px;
        cursor: pointer;
        background: white;
        border-bottom: 1px solid #dedede;
    }

    .sugerencia-item:hover {
        background: #f0f0f0;
    }

    .sugerencia-item small {
        font-weight: normal;
        font-size: 0.8rem;
        color: #555 !important;
        margin-left: 8px;
    }
    </style>

</head>
<body>

<!-- Menú lateral actualizado -->
<div class="sidebar">
    <h4>BN SAC</h4>
    <div class="user mb-3">👤 <?= $_SESSION['usuario'] ?? 'usuario' ?></div>

    <a href="index.php" class="<?= $pagina_actual=='index.php'?'active':'' ?>">Inicio</a>
    <a href="ventas.php" class="<?= $pagina_actual=='ventas.php'?'active':'' ?>">Ventas</a>
    <a href="productos.php" class="<?= $pagina_actual=='productos.php'?'active':'' ?>">Productos</a>
    <a href="clientes.php" class="<?= $pagina_actual=='clientes.php'?'active':'' ?>">Clientes</a>
    <a href="caja.php" class="<?= $pagina_actual=='caja.php'?'active':'' ?>">Caja</a>

    <!-- SOLO OCULTAR PERSONAS SI NO ES ADMIN -->
    <?php if ($rol == 'admin'): ?>
        <a href="personas.php" class="<?= $pagina_actual=='personas.php'?'active':'' ?>">Personas</a>
    <?php endif; ?>

    <a href="reportes.php" class="<?= $pagina_actual=='reportes.php'?'active':'' ?>">Reportes</a>

    <a href="logout.php" class="logout text-white">Salir</a>
</div>


</head>
<body class="bg-light">
<div class="container mt-4">
    <h2 class="mb-4">Nueva Venta</h2>
     <a href="registrar_cliente.php?from=ventas" class="btn btn-success">+ Nuevo Cliente</a>
     <a href="clientes.php?from=ventas" class="btn btn-success">+  Clientes</a>


    <form id="formVenta" method="POST" action="guardar_venta.php">
        <div class="row g-2 align-items-center mb-3">
            <div class="col-md-4">
                <label for="cliente_id" class="form-label">Cliente</label>
                <select id="cliente_id" name="cliente_id" class="form-select">
                    <option value="">-- Cliente (opcional) --</option>
                    <?php if ($clientes): while($c = $clientes->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nombre']); ?></option>
                    <?php endwhile; endif; ?>
                </select>
            </div>

            <div class="col-md-4">
                <label for="tipo_comprobante" class="form-label">Tipo de Comprobante</label>
                <select id="tipo_comprobante" name="tipo_comprobante" class="form-select" required>
                    <option value="">-- Seleccione --</option>
                    <option value="boleta">Boleta</option>
                    <option value="factura">Factura</option>
                    <option value="proforma">Proforma</option>
                </select>
            </div>
              <!-- TIPO DE PAGO -->
           <div class="col-md-4" id="grupoTipoPago">
    <label for="tipo_pago" class="form-label">Tipo de Pago</label>
    <select id="tipo_pago" name="tipo_pago" class="form-select" required>
        <option value="contado">Contado</option>
        <option value="yape">Yape</option>
        <option value="plin">Plin</option>
    </select>
</div>

<div class="col-md-4" id="grupoCodigoYape" style="display:none;">
    <label for="codigo_yape" class="form-label">Código (Yape o Plin)</label>
    <input type="text" name="codigo_yape" id="codigo_yape" class="form-control" 
        placeholder="Ej: 123" pattern="[0-9]{3}" maxlength="3"
        oninput="this.value = this.value.replace(/[^0-9]/g,'');">
</div>


        </div>

         <!-- buscar producto habido -->
        <div class="row g-5 align-items-center mb-3">
            <div class="col-md-12">
                <label for="buscar_producto" class="form-label">Buscar producto (código o nombre) y presiona Enter</label>
                <input type="text" id="buscar_producto" class="form-control form-control-lg" autocomplete="off" placeholder="Escanear código o escribir nombre y presionar Enter">
            <div id="sugerencias" 
     style="position:absolute; z-index:1000; width:95%; display:none;" 
     class="list-group">
</div>

            
            </div>
        </div>

        <!-- Tabla de productos -->
        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered align-middle" id="tabla_venta">
                    <thead class="table-dark text-center">
                        <tr>
                            <th class="small-cell">#</th>
                            <th>Código</th>
                            <th>Descripción</th>
                            <th style="width:120px;">Cantidad</th>
                            <th style="width:140px;">Precio (S/)</th>
                            <th style="width:140px;">Total (S/)</th>
                            <th class="small-cell">Opciones</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>

                <div class="d-flex justify-content-end">
                    <h4>Total de la venta: <span id="total_venta" class="ms-2">S/ 0.00</span></h4>
                </div>
            </div>
        </div>

        <!-- Hidden con los productos en JSON -->
        <input type="hidden" name="productos_json" id="productos_json">

        <div class="d-flex justify-content-between mt-3">
            <a href="index.php" class="btn btn-secondary">← Volver al inicio</a>
            <button type="submit" class="btn btn-success">💾 Guardar Venta</button>
        </div>
    </form>
</div>

<!-- Modal de Confirmación de Pago -->
<div class="modal fade" id="modalPago" tabindex="-1" aria-labelledby="modalPagoLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="modalPagoLabel">Confirmar Pago</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Total a Pagar</label>
          <input type="text" class="form-control" id="modalTotal" readonly>
        </div>
        <div id="grupoPagoModal">
            <div class="mb-3">
              <label class="form-label">Monto Entregado</label>
              <input type="number" step="0.01" class="form-control" id="montoEntregado">
            </div>
            <div class="mb-3">
              <label class="form-label">Vuelto</label>
              <input type="text" class="form-control" id="vuelto" readonly>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-success" id="btnConfirmarVenta">Confirmar y Guardar Venta</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
const buscarInput = document.getElementById('buscar_producto');
let productos = [];

buscarInput.focus();

// 🚩 Mostrar / ocultar tipo de pago según comprobante
document.getElementById("tipo_comprobante").addEventListener("change", function() {
    if (this.value === "proforma") {
        document.getElementById("grupoTipoPago").style.display = "none";
    } else {
        document.getElementById("grupoTipoPago").style.display = "block";
    }
});


// 🚩 Mostrar / ocultar campo Código Yape según tipo de pago
document.getElementById("tipo_pago").addEventListener("change", function () {
    const campoYape = document.getElementById("grupoCodigoYape");
    if (this.value === "yape") {
        campoYape.style.display = "block";
        document.getElementById("codigo_yape").setAttribute("required", "required");
    } else {
        campoYape.style.display = "none";
        document.getElementById("codigo_yape").removeAttribute("required");
    }
});


// Capturar Enter en el input
buscarInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        e.preventDefault();
        const q = buscarInput.value.trim();
        if (q.length === 0) return;
        buscarProducto(q);
    }
});

function buscarProducto(q) {
    fetch('buscar_producto.php?q=' + encodeURIComponent(q))
        .then(resp => resp.json())
        .then(data => {
            if (data.ok) {
                agregarOIncrementar(data.producto);
                buscarInput.value = '';
                buscarInput.focus();
            } else {
                alert(data.msg || 'Producto no encontrado');
            }
        })
        .catch(err => {
            console.error('Error al buscar producto', err);
            alert('Error al buscar producto (ver consola)');
        });
}
function agregarOIncrementar(prod) {
    // Asegurar que stock es número
    prod.stock = parseInt(prod.stock) || 0;

    // Si no hay stock, avisar y no agregar
    if (prod.stock <= 0) {
        alert("❌ El producto '" + (prod.descripcion || prod.codigo_barras || '') + "' no tiene stock disponible.");
        return;
    }

    const existingIndex = productos.findIndex(p => p.id == prod.id);

    if (existingIndex !== -1) {
        // verificar que no supere el stock al sumar 1
        const nuevaCantidad = Number(productos[existingIndex].cantidad) + 1;
        if (nuevaCantidad > prod.stock) {
            alert("❌ No puedes agregar más unidades. Stock disponible: " + prod.stock);
            return;
        }
        productos[existingIndex].cantidad = nuevaCantidad;
    } else {
        productos.push({
            id: prod.id,
            codigo: prod.codigo_barras || prod.codigo || '',
            descripcion: prod.descripcion,
            precio: parseFloat(prod.precio_venta || prod.precio) || 0,
            stock: prod.stock,
            cantidad: 1
        });
    }
    actualizarTabla();
}



function actualizarTabla() {
    const tbody = document.querySelector('#tabla_venta tbody');
    tbody.innerHTML = '';
    let totalVenta = 0;

    productos.forEach((p, idx) => {
        const subtotal = p.precio * p.cantidad;
        totalVenta += subtotal;

        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td class="text-center">${idx+1}</td>
            <td class="text-center">${escapeHtml(p.codigo)}</td>
            <td>${escapeHtml(p.descripcion)}</td>
            <td class="text-center">
                <input type="number" min="1" class="form-control form-control-sm text-center qty-input" data-index="${idx}" value="${p.cantidad}">
                ${p.stock !== null ? `<div class="small text-muted">Stock: ${p.stock}</div>` : ''}
            </td>
            <td class="text-end">S/ ${p.precio.toFixed(2)}</td>
            <td class="text-end">S/ ${subtotal.toFixed(2)}</td>
            <td class="text-center">
                <button class="btn btn-sm btn-danger btn-eliminar" data-index="${idx}">🗑</button>
            </td>
        `;
        tbody.appendChild(tr);
    });

    document.getElementById('total_venta').textContent = 'S/ ' + totalVenta.toFixed(2);

    document.querySelectorAll('.qty-input').forEach(input => {
        input.addEventListener('change', function() {
            const i = parseInt(this.dataset.index);
            let val = parseInt(this.value) || 1;
            if (val < 1) val = 1;
            productos[i].cantidad = val;
            actualizarTabla();
        });
    });

    document.querySelectorAll('.btn-eliminar').forEach(btn => {
        btn.addEventListener('click', function() {
            const i = parseInt(this.dataset.index);
            productos.splice(i, 1);
            actualizarTabla();
        });
    });
}

// 🚩 Interceptar el submit
document.getElementById('formVenta').addEventListener('submit', function(e) {
    if (productos.length === 0) {
        e.preventDefault();
        alert('Agrega al menos un producto a la venta.');
        return;
    }

    e.preventDefault(); // No enviar todavía

    // Llenar el JSON oculto
    const productosToSend = productos.map(p => ({
        id: p.id,
        codigo: p.codigo,
        descripcion: p.descripcion,
        cantidad: p.cantidad,
        precio: p.precio
    }));
    document.getElementById('productos_json').value = JSON.stringify(productosToSend);

    let total = productos.reduce((sum, p) => sum + (p.cantidad * p.precio), 0);
    document.getElementById("modalTotal").value = total.toFixed(2);

    // 🚩 Nuevo: si es proforma, guardar directo sin modal
    const tipoComprobante = document.getElementById("tipo_comprobante").value;
    if (tipoComprobante === "proforma") {
        this.submit(); // guarda directo
        return;
    }

    // Si no es proforma, abrir modal de pago
    let modal = new bootstrap.Modal(document.getElementById("modalPago"));
    modal.show();
});


// 🚩 Calcular vuelto en tiempo real
document.getElementById("montoEntregado").addEventListener("input", () => {
    let entregado = parseFloat(document.getElementById("montoEntregado").value) || 0;
    let total = parseFloat(document.getElementById("modalTotal").value) || 0;
    let vuelto = entregado - total;
    document.getElementById("vuelto").value = (vuelto >= 0 ? vuelto.toFixed(2) : "Falta dinero");
});

// 🚩 Confirmar y enviar realmente el formulario
document.getElementById("btnConfirmarVenta").addEventListener("click", () => {
    document.getElementById("formVenta").submit();
});

function escapeHtml(text) {
  if (!text) return '';
  return text.replace(/[&<>"']/g, function(m) {
    return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[m]);
  });
}
</script>

<script>
/* ---------- Helper para escapar texto (evita inyección al insertar HTML) ---------- */
function escapeHtml(str) {
    if (str === null || str === undefined) return '';
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

/* ---------- Mecanismo de búsqueda mientras escribes (usa buscar_sugerencias.php) ---------- */
const inputBuscar = document.getElementById("buscar_nombre");
const contenedorResultados = document.getElementById("resultados");

let controladorFetch = null; // para cancelar fetch anterior si se usa AbortController (opcional)

inputBuscar.addEventListener("input", function() {
    const texto = this.value.trim();

    if (texto.length < 1) {
        contenedorResultados.style.display = "none";
        contenedorResultados.innerHTML = "";
        return;
    }

    // consulta a buscar_sugerencias.php
    fetch("buscar_sugerencias.php?texto=" + encodeURIComponent(texto))
        .then(resp => resp.text())
        .then(html => {
            contenedorResultados.innerHTML = html;
            contenedorResultados.style.display = "block";

            // agregar manejador a cada sugerencia
            const items = contenedorResultados.querySelectorAll(".sugerencia-item");
            items.forEach(item => {
                item.removeEventListener("click", onClickSugerencia);
                item.addEventListener("click", onClickSugerencia);
            });
        })
        .catch(err => {
            console.error("Error en sugerencias:", err);
            contenedorResultados.style.display = "none";
        });
});

/* ---------- Al hacer clic en una sugerencia: pedir producto por ID y agregar fila ---------- */
function onClickSugerencia(ev) {
    const id = this.getAttribute("data-id");
    if (!id) return;

    // opcional: colocar texto en el input y ocultar sugerencias
    inputBuscar.value = this.textContent.trim();
    contenedorResultados.style.display = "none";

    // pedir al servidor el producto completo
    fetch("obtener_producto.php?id=" + encodeURIComponent(id))
        .then(resp => resp.json())
        .then(json => {
            if (json.ok && json.producto) {
                agregarFila(json.producto);
            } else {
                alert(json.msg || "Producto no encontrado");
            }
        })
        .catch(err => {
            console.error("Error al obtener producto:", err);
        });
}

/* ---------- Función que construye la fila y la agrega al <tbody> de la tabla ---------- */
function agregarFila(prod) {
    // prod debe tener: id, codigo_barras, descripcion, precio_compra, precio_venta, stock, estado, fecha_ingreso, fecha_vencimiento
    const tbody = document.querySelector("table.table tbody");
    if (!tbody) {
        console.error("No se encontró la tabla para agregar la fila.");
        return;
    }

    // calcular número de fila (#)
    // asumimos que la columna # refleja el orden visual; contamos filas actuales y sumamos 1
    let contador = tbody.querySelectorAll("tr").length + 1;

    // calcular utilidad
    const precio_compra = parseFloat(prod.precio_compra) || 0;
    const precio_venta = parseFloat(prod.precio_venta) || 0;
    const utilidad = (precio_venta - precio_compra).toFixed(2);

    // badge stock bajo si aplica
    let alerta = "";
    const stock = parseFloat(prod.stock) || 0;
    if (stock <= 10) {
        alerta = ' <span class="badge bg-danger">¡Stock bajo!</span>';
    }

    // construir las opciones (mismos enlaces que usas en tu tabla) — usar escapeHtml para valores textuales
    const idEsc = encodeURIComponent(prod.id);
    const opciones = 
        "<a href='aumentar_stock.php?id=" + idEsc + "' class='btn btn-sm btn-primary mb-1'>+ Stock</a> " +
        "<a href='disminuir_stock.php?id=" + idEsc + "' class='btn btn-sm btn-warning mb-1'>- Stock</a> " +
        "<a href='editar_producto.php?id=" + idEsc + "' class='btn btn-sm btn-info mb-1'>Editar</a> " +
        "<a href='eliminar_producto.php?id=" + idEsc + "' class='btn btn-sm btn-danger mb-1' onclick=\"return confirm('¿Seguro que deseas eliminar este producto?');\">Eliminar</a>";

    // crear fila con document.createElement para evitar problemas
    const tr = document.createElement("tr");

    // celdas en el mismo orden que tu tabla original
    const tdNumero = document.createElement("td");
    tdNumero.className = "";
    tdNumero.textContent = contador;

    const tdCodigo = document.createElement("td");
    tdCodigo.textContent = prod.codigo_barras || "";

    const tdDesc = document.createElement("td");
    tdDesc.textContent = prod.descripcion || "";

    const tdCompra = document.createElement("td");
    tdCompra.innerHTML = "S/. " + parseFloat(precio_compra).toFixed(2);

    const tdVenta = document.createElement("td");
    tdVenta.innerHTML = "S/. " + parseFloat(precio_venta).toFixed(2);

    const tdUtilidad = document.createElement("td");
    tdUtilidad.innerHTML = "S/. " + utilidad;

    const tdStock = document.createElement("td");
    tdStock.innerHTML = escapeHtml(String(stock)) + (alerta ? " " + alerta : "");

    const tdEstado = document.createElement("td");
    tdEstado.textContent = prod.estado || "";

    const tdIngreso = document.createElement("td");
    tdIngreso.textContent = prod.fecha_ingreso || "";

    const tdVenc = document.createElement("td");
    tdVenc.textContent = prod.fecha_vencimiento || "";

    const tdOpciones = document.createElement("td");
    tdOpciones.className = "text-center";
    tdOpciones.innerHTML = opciones;

    // anexar celdas a la fila
    tr.appendChild(tdNumero);
    tr.appendChild(tdCodigo);
    tr.appendChild(tdDesc);
    tr.appendChild(tdCompra);
    tr.appendChild(tdVenta);
    tr.appendChild(tdUtilidad);
    tr.appendChild(tdStock);
    tr.appendChild(tdEstado);
    tr.appendChild(tdIngreso);
    tr.appendChild(tdVenc);
    tr.appendChild(tdOpciones);

    // agregar la fila al final del tbody
    tbody.appendChild(tr);

    // Opcional: si quieres que el contador de la columna # sea consecutivo consistente con la vista,
    // podrías renumerar todas las filas (no obligatorio). Aquí renumeramos para mantener orden correcto.
    renumerarTabla();
}

/* ---------- Renumerar la primera columna (#) para consistencia ---------- */
function renumerarTabla() {
    const filas = document.querySelectorAll("table.table tbody tr");
    filas.forEach((fila, index) => {
        const primeraCelda = fila.querySelector("td");
        if (primeraCelda) primeraCelda.textContent = index + 1;
    });
}

/* ---------- Cerrar sugerencias al hacer clic fuera ---------- */
document.addEventListener("click", function(e) {
    if (!contenedorResultados.contains(e.target) && e.target !== inputBuscar) {
        contenedorResultados.style.display = "none";
    }
});
</script>

<script>
const inputProd = document.getElementById("buscar_producto");
const boxSug = document.getElementById("sugerencias");

inputProd.addEventListener("input", function() {
    let texto = this.value.trim();
    if (texto.length < 1) {
        boxSug.style.display = "none";
        boxSug.innerHTML = "";
        return;
    }

    fetch("buscar_sugerencias_venta.php?texto=" + encodeURIComponent(texto))
        .then(r => r.text())
        .then(html => {
            boxSug.innerHTML = html;
            boxSug.style.display = "block";

            document.querySelectorAll(".sugerencia-item").forEach(item => {
                item.addEventListener("click", function () {
                    
                    const prod = {
                        id: this.dataset.id,
                        codigo: this.dataset.codigo,
                        descripcion: this.dataset.descripcion,
                        precio_venta: this.dataset.precio,
                        stock: this.dataset.stock
                    };

                    agregarOIncrementar(prod);

                    inputProd.value = "";
                    boxSug.style.display = "none";
                    inputProd.focus();
                });
            });
        });
});

// ocultar sugerencias al hacer clic fuera
document.addEventListener("click", function(e){
    if (!boxSug.contains(e.target) && e.target !== inputProd) {
        boxSug.style.display = "none";
    }
});
</script>



<script>
document.getElementById("tipo_pago").addEventListener("change", function () {
    let tipo = this.value;
    let grupo = document.getElementById("grupoCodigoYape");

    if (tipo === "yape" || tipo === "plin") {
        grupo.style.display = "block";
        document.getElementById("codigo_yape").required = true;
    } else {
        grupo.style.display = "none";
        document.getElementById("codigo_yape").required = false;
        document.getElementById("codigo_yape").value = "";
    }
});
</script>



</body>
</html>
