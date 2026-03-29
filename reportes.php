<?php

include "includes/header.php";
?>

<div class="container-fluid mt-4">
    
 <style>
        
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

<!-- Menú lateral actualizado -->
<div class="sidebar">
    <h4>BN SAC</h4>
      <div class="user mb-3">👤 <?= htmlspecialchars($_SESSION['usuario'] ?? 'Usuario') ?></div>
   
    <a href="index.php"><i class="bi bi-house"></i> Inicio</a>
    <a href="ventas.php" ><i class="bi bi-box-seam"></i> Ventas</a>
    <a href="productos.php" class=""><i class="bi bi-box-seam"></i> Productos</a>
    <a href="clientes.php"><i class="bi bi-people"></i> Clientes</a>
    <a href="caja.php"><i class="bi bi-cash-coin"></i> Caja</a>
    <a href="personas.php"><i class="bi bi-person-lines-fill"></i> Personas</a>
    <a href="reportes.php" class="active"><i class="bi bi-journal-text"></i> Reportes</a>

    <a href="logout.php" class="logout text-white"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>

<!--FALTA REVISAR REPORTES.PHP--><!-- Menú lateral actualizado --><!-- Menú lateral actualizado --><!-- Menú lateral actualizado --><!-- Menú lateral actualizado -->


    <div class="row">
        <!-- Sidebar de Reportes -->
        <div class="col-md-3 col-lg-2">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span><i class="bi bi-journal-text"></i> Reportes</span>
                    <button class="btn btn-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#menuReportes" aria-expanded="true">
                        <i class="bi bi-chevron-down"></i>
                    </button>
                </div>
                <div class="collapse show" id="menuReportes">
                    <div class="list-group list-group-flush">
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('ventas')">
                            <i class="bi bi-cash-stack me-2"></i> Ventas: contado/yape
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('caja')">
                            <i class="bi bi-cash-coin me-2"></i> Caja
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('ventas_anio')">
                            <i class="bi bi-bar-chart me-2"></i> Ventas por año
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('ventas_mes')">
                            <i class="bi bi-calendar3 me-2"></i> Ventas por mes
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('mas_vendidos')">
                            <i class="bi bi-graph-up me-2"></i> Productos más vendidos
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('menos_vendidos')">
                            <i class="bi bi-graph-down me-2"></i> Productos menos vendidos
                        </a>
                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('nunca_vendidos')">
                            <i class="bi bi-emoji-frown me-2"></i> Productos nunca vendidos
                        </a>
                       <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('baja_existencia')">
                       <i class="bi bi-exclamation-triangle me-2"></i> Productos con baja existencia
                        </a>

                        <a href="#" class="list-group-item list-group-item-action" onclick="mostrarReporte('inventario')">
                         <i class="bi bi-archive me-2"></i> Inventario
                                 </a>

                    </div>
                </div>
            </div>
        </div>

        <!-- Contenedor de reportes -->
        <div class="col-md-9 col-lg-10">
            <div id="contenidoReportes" class="card shadow-sm p-4">
                <h4 class="text-center text-muted">
                    <i class="bi bi-journal-text"></i> Selecciona un tipo de reporte para visualizarlo
                </h4>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
let grafico = null;

// Función principal: mostrar cualquier reporte en el contenedor existente
function mostrarReporte(tipo) {
    const contenedor = document.getElementById('contenidoReportes');
    if (!contenedor) return console.error('No existe el contenedor #contenidoReportes');

    // Spinner
    contenedor.innerHTML = `
        <div class="text-center p-5">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-3">Cargando reporte...</p>
        </div>`;

    // Si es ventas usamos otra ruta (porque queremos filtro en cliente)
    if (tipo === 'ventas') {
        // Render básico con select y tabla placeholder
        contenedor.innerHTML = `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="text-primary mb-0"><i class="bi bi-cash-stack"></i> Ventas</h4>
                <div class="d-flex align-items-center">
                    <label for="filtroPago" class="me-2 mb-0">Filtrar:</label>
                    <select id="filtroPago" class="form-select form-select-sm me-2" style="width:160px;">
                        <option value="">Todos</option>
                        <option value="contado">Contado</option>
                        <option value="yape">Yape</option>
                    </select>
                    <button id="btnRecargarVentas" class="btn btn-sm btn-outline-primary">Recargar</button>
                </div>
            </div>
            <div id="tablaVentas">Cargando...</div>
            <div id="totalVentas" class="text-end mt-3 fw-bold text-primary"></div>
        `;

        // event listeners
        document.getElementById('filtroPago').addEventListener('change', () => {
            const v = document.getElementById('filtroPago').value;
            cargarVentas(v);
        });
        document.getElementById('btnRecargarVentas').addEventListener('click', () => {
            const v = document.getElementById('filtroPago').value;
            cargarVentas(v);
        });

        // carga inicial
        cargarVentas('');
        return;
    }

    // Para los demás, pedimos al backend y renderizamos según tipo
    fetch('reportes_datos.php?tipo=' + tipo)
        .then(r => r.json())
        .then(data => {
            // Manejo genérico de error
            if (data === null) {
                contenedor.innerHTML = `<div class="alert alert-danger">Respuesta inválida del servidor.</div>`;
                return;
            }
            if (data.error) {
                contenedor.innerHTML = `<div class="alert alert-danger"><b>Error:</b> ${data.error}</div>`;
                return;
            }
            // Aceptamos tanto {"ok":true,...} como estructuras específicas
            switch (tipo) {
                case 'caja':
                    renderCaja(contenedor, data);
                    break;

                case 'ventas_anio':
                    renderVentasAnio(contenedor, data);
                    break;

                case 'ventas_mes':
                    renderVentasMes(contenedor, data);
                    break;

                case 'mas_vendidos':
                case 'menos_vendidos':
                    renderVentasProductos(contenedor, data, tipo);
                    break;

               case 'nunca_vendidos':
    renderProductosNuncaVendidos(contenedor, data);
    break;


               case 'baja_existencia':
    renderProductosBajaExistencia(contenedor, data);
    break;

case 'inventario':
    renderInventario(contenedor, data);
    break;

            }
        })
        .catch(err => {
            contenedor.innerHTML = `<div class="alert alert-danger">Error al cargar los datos: ${err}</div>`;
            console.error(err);
        });
}

// -------------------- funciones auxiliares --------------------

function cargarVentas(filtro = '') {
    const tablaContenedor = document.getElementById('tablaVentas');
    const totalCont = document.getElementById('totalVentas');
    if (!tablaContenedor) return;

    tablaContenedor.innerHTML = `<div class="text-center p-4"><div class="spinner-border text-primary"></div></div>`;
    totalCont.textContent = '';

    // Nota: reportes_datos.php acepta &pago=contado|yape
    fetch('reportes_datos.php?tipo=ventas&pago=' + encodeURIComponent(filtro))
        .then(r => r.json())
        .then(data => {
            if (!data || data.error || !data.ok) {
                const msg = data && (data.error || data.msg) ? (data.error || data.msg) : 'No se pudieron obtener ventas';
                tablaContenedor.innerHTML = `<div class="alert alert-warning text-center">${msg}</div>`;
                return;
            }

            if (!Array.isArray(data.ventas) || data.ventas.length === 0) {
                tablaContenedor.innerHTML = `<div class="alert alert-warning text-center">No hay registros a mostrar.</div>`;
                totalCont.innerHTML = `<h5>Total General: S/ 0.00</h5>`;
                return;
            }

            // construir tabla
            let totalGeneral = 0;
            let html = `
                <div class="table-responsive">
                    <table class="table table-striped align-middle table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha</th>
                                <th>Tipo de Pago</th>
                                <th class="text-end">Total (S/)</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            data.ventas.forEach(v => {
                const t = parseFloat(v.total || v.total || 0);
                totalGeneral += isNaN(t) ? 0 : t;
                html += `<tr>
                            <td>${v.id}</td>
                            <td>${escapeHtml(v.cliente)}</td>
                            <td>${v.fecha}</td>
                            <td>${v.tipo_pago}</td>
                            <td class="text-end"><strong>S/ ${ (isNaN(t) ? 0 : t).toFixed(2) }</strong></td>
                         </tr>`;
            });
            html += `</tbody></table></div>`;
            tablaContenedor.innerHTML = html;
            totalCont.innerHTML = `<h5>Total General: S/ ${totalGeneral.toFixed(2)}</h5>`;
        })
        .catch(err => {
            tablaContenedor.innerHTML = `<div class="alert alert-danger">Error al cargar las ventas: ${err}</div>`;
            console.error(err);
        });
}

// Render del reporte de caja con tarjetas y tabla de movimientos
function renderCaja(contenedor, data) {
    // Compatibilidad con distintos formatos
    const ventas_contado = parseFloat(data.ventas_contado || data.ventas_contado === 0 ? data.ventas_contado : 0) || 0;
    const ventas_yape = parseFloat(data.ventas_yape || data.ventas_yape === 0 ? data.ventas_yape : 0) || 0;
    const ingresos = parseFloat(data.ingresos || 0) || 0;
    const egresos = parseFloat(data.egresos || 0) || 0;
    const total_general = parseFloat(data.total_general || (ventas_contado + ventas_yape + ingresos - egresos)) || 0;
    const movimientos = Array.isArray(data.movimientos) ? data.movimientos : (data.movimientos || []);

    // construir HTML
    let html = `
        <h4 class="text-primary mb-3"><i class="bi bi-cash-coin"></i> Caja</h4>
        <div class="row g-3 mb-3">
            <div class="col-sm-6 col-md-3">
                <div class="card text-white bg-success h-100">
                    <div class="card-body">
                        <h6 class="card-title">Ventas Contado</h6>
                        <p class="card-text fs-4">S/ ${ventas_contado.toFixed(2)}</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card text-white bg-info h-100">
                    <div class="card-body">
                        <h6 class="card-title">Ventas Yape</h6>
                        <p class="card-text fs-4">S/ ${ventas_yape.toFixed(2)}</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card text-white bg-primary h-100">
                    <div class="card-body">
                        <h6 class="card-title">Ingresos</h6>
                        <p class="card-text fs-4">S/ ${ingresos.toFixed(2)}</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <div class="card text-white bg-danger h-100">
                    <div class="card-body">
                        <h6 class="card-title">Egresos</h6>
                        <p class="card-text fs-4">S/ ${egresos.toFixed(2)}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="alert alert-dark text-center fs-5">
            <strong>Total en Caja: S/ ${total_general.toFixed(2)}</strong>
        </div>

        <h5 class="mt-4">Movimientos</h5>
        <div class="table-responsive">
            <table class="table table-sm table-striped mt-2">
                <thead class="table-secondary">
                    <tr>
                        <th>Fecha</th>
                        <th>Tipo</th>
                        <th>Descripción</th>
                        <th class="text-end">Monto (S/)</th>
                    </tr>
                </thead>
                <tbody>
    `;

    if (movimientos.length === 0) {
        html += `<tr><td colspan="4" class="text-center">No hay movimientos registrados.</td></tr>`;
    } else {
        movimientos.forEach(m => {
            const monto = parseFloat(m.monto || 0) || 0;
            html += `<tr>
                        <td>${m.fecha}</td>
                        <td>${m.tipo_movimiento}</td>
                        <td>${escapeHtml(m.descripcion)}</td>
                        <td class="text-end">S/ ${monto.toFixed(2)}</td>
                    </tr>`;
        });
    }

    html += `</tbody></table></div>`;

    contenedor.innerHTML = html;
}
//////////////////////////////////////////////////////////////////////////
// Ventas por año
async function renderVentasAnio(contenedor, data) {
    if (!data.ok) {
        contenedor.innerHTML = `
            <div class="alert alert-danger shadow-sm">
                <i class="bi bi-x-circle"></i> Error al cargar los datos de ventas.
            </div>`;
        return;
    }

    const aniosConDatos = data.anios.map(a => parseInt(a.anio));
    const anioActual = new Date().getFullYear();
    const primerAnio = Math.min(...aniosConDatos);
    const ultimoAnio = anioActual + 1; // Incluye un año más que el actual

    // Estructura base del componente
    contenedor.innerHTML = `
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar3"></i> Ventas por Año</h5>
                <span class="small opacity-75">Selecciona un año del calendario</span>
            </div>
            <div class="card-body">
                <div id="gridAnios" class="d-flex flex-wrap gap-2 justify-content-center"></div>
                <div id="resultadoAnio" class="mt-4"></div>
            </div>
        </div>
    `;

    const gridAnios = contenedor.querySelector("#gridAnios");
    const resultadoAnio = contenedor.querySelector("#resultadoAnio");

    // Crear las tarjetas de años
    for (let a = primerAnio; a <= ultimoAnio; a++) {
        const tieneDatos = aniosConDatos.includes(a);
        const esFuturo = a > anioActual;

        gridAnios.innerHTML += `
            <div class="anio-card border rounded-3 p-3 text-center shadow-sm ${tieneDatos ? 'bg-light' : 'bg-body-tertiary'}"
                 data-anio="${a}"
                 style="cursor:pointer; width:90px; transition:all 0.2s ease;">
                <div class="fw-bold ${esFuturo ? 'text-secondary' : tieneDatos ? 'text-primary' : 'text-muted'}">
                    ${a}
                </div>
                <small class="${tieneDatos ? 'text-success' : esFuturo ? 'text-warning' : 'text-muted'}">
                    ${tieneDatos ? 'Disponible' : esFuturo ? 'Próximo' : 'Sin datos'}
                </small>
            </div>
        `;
    }

    // Estilo dinámico con hover
    const estilo = document.createElement("style");
    estilo.innerHTML = `
        .anio-card:hover {
            transform: scale(1.05);
            box-shadow: 0 0 8px rgba(0,0,0,0.2);
        }
        .anio-card.selected {
            background-color: #7890b3ff !important;
            color: white !important;
        }
    `;
    document.head.appendChild(estilo);

    // Evento al hacer clic en un año
    gridAnios.querySelectorAll(".anio-card").forEach(card => {
        card.addEventListener("click", () => {
            const anio = parseInt(card.dataset.anio);

            // Marcar selección visual
            gridAnios.querySelectorAll(".anio-card").forEach(c => c.classList.remove("selected"));
            card.classList.add("selected");

            // Buscar datos
            const fila = data.anios.find(a => parseInt(a.anio) === anio);

            if (!fila) {
                if (anio > anioActual) {
                    resultadoAnio.innerHTML = `
                        <div class="alert alert-info mt-3 text-center">
                            <i class="bi bi-clock-history"></i> El año <strong>${anio}</strong> aún no ha comenzado.
                        </div>`;
                } else {
                    resultadoAnio.innerHTML = `
                        <div class="alert alert-warning mt-3 text-center">
                            <i class="bi bi-exclamation-triangle"></i> No hay datos registrados para el año <strong>${anio}</strong>.
                        </div>`;
                }
                return;
            }

            // Mostrar datos en tabla
            resultadoAnio.innerHTML = `
                <table class="table table-hover align-middle text-center mt-3">
                    <thead class="table-dark">
                        <tr>
                            <th>Año</th>
                            <th>Total de Ventas (S/)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>${fila.anio}</strong></td>
                            <td class="text-success fw-bold">S/ ${parseFloat(fila.total_anual).toFixed(2)}</td>
                        </tr>
                    </tbody>
                </table>
            `;
        });
    });
}

////////////////////////////////////////////////////////////////////////////////
// Ventas por mes
function renderVentasMes(contenedor, data) {
    if (!data.ok) {
        contenedor.innerHTML = `<div class="alert alert-danger">Error al cargar los datos de ventas por mes.</div>`;
        return;
    }

    const mesesNombres = ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio", "Agosto", "Setiembre", "Octubre", "Noviembre", "Diciembre"];
    const anioActual = new Date().getFullYear();
    const mesActual = new Date().getMonth() + 1;

    // Crear selector de mes tipo calendario
    contenedor.innerHTML = `
        <div class="card shadow-sm border-0">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar3"></i> Ventas por Mes</h5>
                <div class="d-flex align-items-center">
                    <label for="selectMes" class="me-2 fw-bold">Seleccionar mes:</label>
                    <input type="month" id="selectMes" class="form-control form-control-sm" 
                           value="${anioActual}-${String(mesActual).padStart(2, '0')}" 
                           style="width: 160px;">
                </div>
            </div>
            <div class="card-body">
                <div id="tablaVentasMes" class="table-responsive"></div>
            </div>
        </div>
    `;

    const inputMes = contenedor.querySelector("#selectMes");
    const tablaContenedor = contenedor.querySelector("#tablaVentasMes");

    // Función para mostrar los datos del mes seleccionado
    function mostrarDatos(anoMes) {
        const [anio, mes] = anoMes.split("-");
        const fila = data.meses.find(m => parseInt(m.mes) === parseInt(mes) && data.anio == anio);

        if (!fila) {
            tablaContenedor.innerHTML = `
                <div class="alert alert-warning mt-3">
                    <i class="bi bi-exclamation-triangle"></i> No hay datos registrados para 
                    <strong>${mesesNombres[parseInt(mes) - 1]} ${anio}</strong>.
                </div>`;
            return;
        }

        tablaContenedor.innerHTML = `
            <table class="table table-hover align-middle text-center mt-2">
                <thead class="table-dark">
                    <tr>
                        <th>Mes</th>
                        <th>Total de Ventas (S/)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>${mesesNombres[parseInt(fila.mes) - 1]}</strong></td>
                        <td class="text-success fw-bold">S/ ${parseFloat(fila.total_mes).toFixed(2)}</td>
                    </tr>
                </tbody>
            </table>`;
    }

    // Mostrar el mes actual al cargar
    const valorInicial = `${anioActual}-${String(mesActual).padStart(2, '0')}`;
    mostrarDatos(valorInicial);

    // Detectar cambios en el calendario
    inputMes.addEventListener("change", (e) => {
        mostrarDatos(e.target.value);
    });
}
///////////////////////////////////////////////////////////////////////////////////
// Productos (mas/menos)
function renderVentasProductos(contenedor, data, tipo) {
    if (!data.ok || !data.productos || data.productos.length === 0) {
        contenedor.innerHTML = `
            <div class="alert alert-warning text-center mt-3">
                <i class="bi bi-exclamation-triangle"></i> No hay datos de productos disponibles.
            </div>`;
        return;
    }

    const titulo =
        tipo === "mas_vendidos"
            ? "Productos más vendidos"
            : tipo === "menos_vendidos"
            ? "Productos menos vendidos"
            : "Listado de productos";

    // Estructura principal
    contenedor.innerHTML = `
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-graph-up"></i> ${titulo}</h5>
                <input type="text" id="buscadorProducto" class="form-control form-control-sm w-50" placeholder="Buscar producto...">
            </div>
            <div class="card-body">
                <div id="graficoProductos" style="height: 250px;">
                    <canvas id="chartProductos"></canvas>
                </div>
                <div class="table-responsive mt-4">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Producto</th>
                                <th>Cantidad Vendida</th>
                                <th>Stock</th>
                                <th>Precio Venta (S/)</th>
                            </tr>
                        </thead>
                        <tbody id="tablaProductos"></tbody>
                    </table>
                </div>
            </div>
        </div>
    `;

    const tablaProductos = contenedor.querySelector("#tablaProductos");
    const buscador = contenedor.querySelector("#buscadorProducto");

    // Función para renderizar filas
    function renderTabla(filtro = "") {
        const productosFiltrados = data.productos.filter((p) =>
            p.descripcion.toLowerCase().includes(filtro.toLowerCase())
        );

        if (productosFiltrados.length === 0) {
            tablaProductos.innerHTML = `
                <tr><td colspan="4" class="text-muted text-center">
                <i class="bi bi-search"></i> No se encontraron resultados.</td></tr>`;
            actualizarGrafico([]);
            return;
        }

        tablaProductos.innerHTML = productosFiltrados
            .map(
                (p) => `
                <tr>
                    <td class="text-start">${p.descripcion}</td>
                    <td class="fw-bold text-success">${p.total_vendido ?? 0}</td>
                    <td class="fw-bold text-primary">${p.stock ?? 0}</td>
                    <td class="fw-bold text-dark">S/ ${parseFloat(p.precio_venta ?? 0).toFixed(2)}</td>
                </tr>`
            )
            .join("");

        actualizarGrafico(productosFiltrados);
    }

    // Inicializa gráfico
    let chart = null;
    function actualizarGrafico(productos) {
        const ctx = document.getElementById("chartProductos");
        if (chart) chart.destroy();

        const labels = productos.map((p) =>
            p.descripcion.length > 15 ? p.descripcion.slice(0, 15) + "..." : p.descripcion
        );
        const valores = productos.map((p) => p.total_vendido ?? 0);

        chart = new Chart(ctx, {
            type: "bar",
            data: {
                labels,
                datasets: [
                    {
                        label: "Cantidad Vendida",
                        data: valores,
                        backgroundColor: "rgba(13, 110, 253, 0.6)",
                        borderColor: "rgba(13, 110, 253, 1)",
                        borderWidth: 1,
                        borderRadius: 6,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: { backgroundColor: "#0d6efd" },
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } },
                    x: { ticks: { autoSkip: true, maxTicksLimit: 6 } },
                },
            },
        });
    }

    // Evento buscador
    buscador.addEventListener("input", (e) => renderTabla(e.target.value));

    // Render inicial
    renderTabla();
}


/////////////////////////////////////////////////////////////////////////////////////
// Productos nunca vendidos
function renderProductosNuncaVendidos(contenedor, data) {
  if (!data.ok) {
    contenedor.innerHTML = `
      <div class="alert alert-danger text-center mt-3">
        <i class="bi bi-x-circle"></i> Error al cargar los productos.
      </div>`;
    return;
  }

  if (!data.productos || data.productos.length === 0) {
    contenedor.innerHTML = `
      <div class="alert alert-success text-center mt-3">
        <i class="bi bi-emoji-laughing"></i> ¡Excelente! Todos los productos se han vendido al menos una vez.
      </div>`;
    return;
  }

  // Generar HTML dinámico
  let html = `
    <div class="card shadow-sm mt-3 border-0">
      <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Productos Nunca Vendidos</h5>
        <span class="badge bg-light text-dark">${data.productos.length}</span>
      </div>
      <div class="card-body">
        <div class="input-group mb-3">
          <span class="input-group-text bg-secondary text-white"><i class="bi bi-search"></i></span>
          <input type="text" id="buscarNunca" class="form-control" placeholder="Buscar producto...">
        </div>

        <div class="table-responsive">
          <table class="table table-hover align-middle text-center">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Descripción</th>
                <th>Precio Venta (S/)</th>
                <th>Stock</th>
                <th>Estado</th>
              </tr>
            </thead>
            <tbody id="tablaNuncaVendidos">
              ${data.productos.map((p, i) => `
                <tr>
                  <td>${i + 1}</td>
                  <td class="text-start">${p.descripcion}</td>
                  <td class="text-success fw-bold">S/ ${p.precio_venta}</td>
                  <td>${p.stock}</td>
                  <td>
                    <span class="badge ${p.estado === 'HABIDO' ? 'bg-success' : 'bg-secondary'}">
                      ${p.estado}
                    </span>
                  </td>
                </tr>`).join('')}
            </tbody>
          </table>
        </div>
      </div>
    </div>
  `;

  contenedor.innerHTML = html;

  // Filtro dinámico (buscador)
  const input = contenedor.querySelector('#buscarNunca');
  const filas = contenedor.querySelectorAll('#tablaNuncaVendidos tr');

  input.addEventListener('keyup', () => {
    const filtro = input.value.toLowerCase();
    filas.forEach(fila => {
      fila.style.display = fila.innerText.toLowerCase().includes(filtro) ? '' : 'none';
    });
  });
}


/////////////////////////////////////////////////////////////////////////////////////
// Productos con baja existencia
/////////////////////////////////////////////////////////////////////////////////////
// Productos con baja existencia
/////////////////////////////////////////////////////////////////////////////////////
// Productos con baja existencia
f// -----------------------------------------------------------------------------
// Productos con baja existencia
function renderProductosBajaExistencia(contenedor, data) {
  if (!data.ok) {
    contenedor.innerHTML = `
      <div class="alert alert-danger text-center mt-3">
        <i class="bi bi-x-circle"></i> Error al cargar los productos con baja existencia.
      </div>`;
    return;
  }

  const productos = data.productos || [];
  const limite = data.limite || 5;

  // Encabezado
  let html = `
    <div class="card shadow border-0">
      <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-exclamation-triangle"></i> Productos con baja existencia</h5>
        <span class="badge bg-dark text-white">Límite: ${limite}</span>
      </div>
      <div class="card-body">
  `;

  if (productos.length === 0) {
    html += `
      <div class="alert alert-success text-center">
        <i class="bi bi-check-circle"></i> Todos los productos tienen suficiente stock.
      </div>`;
  } else {
    html += `
      <div class="table-responsive">
        <table class="table table-hover align-middle text-center">
          <thead class="table-danger">
            <tr>
              <th>ID</th>
              <th>Descripción</th>
              <th>Stock</th>
              <th>Precio Venta (S/)</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
    `;

    productos.forEach((p) => {
      const stockClass =
        p.stock <= 0
          ? "bg-danger text-white"
          : p.stock <= limite / 2
          ? "bg-warning text-dark"
          : "bg-light";

      html += `
        <tr class="${stockClass}">
          <td>${p.id}</td>
          <td class="text-start fw-bold">${p.descripcion}</td>
          <td>${p.stock}</td>
          <td>S/ ${parseFloat(p.precio_venta || 0).toFixed(2)}</td>
          <td>${p.estado}</td>
        </tr>`;
    });

    html += `
          </tbody>
        </table>
      </div>`;
  }

  html += `</div></div>`;
  contenedor.innerHTML = html;
}



/////////////////////////////////////////////////////////////////////////////////////
function renderInventario(contenedor, data) {
  if (!data.ok) {
    contenedor.innerHTML = `
      <div class="alert alert-danger text-center mt-3">
        <i class="bi bi-x-circle"></i> Error al cargar el inventario.
      </div>`;
    return;
  }

  const productos = data.productos || [];

  // Cálculos generales
  let totalProductos = productos.length;
  let precioInventario = 0;
  let costoInventario = 0;
  let utilidadTotal = 0;

  productos.forEach((p) => {
    const precio = parseFloat(p.precio_venta || 0);
    const costo = parseFloat(p.precio_compra || 0);
    const stock = parseInt(p.stock || 0);
    precioInventario += precio * stock;
    costoInventario += costo * stock;
  });

  utilidadTotal = precioInventario - costoInventario;

  // HTML principal
  let html = `
    <div class="container-fluid mt-3">
      <div class="row g-3 mb-4">
        <div class="col-md-3">
          <div class="card text-white bg-info shadow-sm">
            <div class="card-body">
              <h3 class="mb-0">${totalProductos}</h3>
              <small>Productos en inventario</small>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-white bg-primary shadow-sm">
            <div class="card-body">
              <h5 class="mb-0">S/ ${precioInventario.toLocaleString("es-PE", { minimumFractionDigits: 2 })}</h5>
              <small> Cantidad S/ Total de productos (P.VENTA)</small>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-dark bg-warning shadow-sm">
            <div class="card-body">
              <h5 class="mb-0">S/ ${costoInventario.toLocaleString("es-PE", { minimumFractionDigits: 2 })}</h5>
              <small>Cantidad S/ Total de productos (P.COMPRA)</small>
            </div>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-white bg-success shadow-sm">
            <div class="card-body">
              <h5 class="mb-0">S/ ${utilidadTotal.toLocaleString("es-PE", { minimumFractionDigits: 2 })}</h5>
              <small>Utilidad total</small>
            </div>
          </div>
        </div>
      </div>

      <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0"><i class="bi bi-archive"></i> Detalle de Inventario</h5>
          <span class="badge bg-light text-dark">Ordenado por stock (menor a mayor)</span>
        </div>
        <div class="card-body">
  `;

  if (productos.length === 0) {
    html += `
      <div class="alert alert-warning text-center">
        <i class="bi bi-info-circle"></i> No hay productos registrados.
      </div>`;
  } else {
    html += `
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle text-center">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Descripción</th>
              <th>Stock</th>
              <th>Precio Compra (S/)</th>
              <th>Precio Venta (S/)</th>
              <th>Utilidad (S/)</th>
              <th>Estado</th>
            </tr>
          </thead>
          <tbody>
    `;

    productos.forEach((p) => {
      const precio = parseFloat(p.precio_venta || 0);
      const costo = parseFloat(p.precio_compra || 0);
      const utilidad = precio - costo;
      const stockClass =
        p.stock <= 0
          ? "text-danger fw-bold"
          : p.stock <= 5
          ? "text-warning fw-bold"
          : "text-success fw-semibold";

      html += `
        <tr>
          <td>${p.id}</td>
          <td class="text-start">${p.descripcion}</td>
          <td class="${stockClass}">${p.stock}</td>
          <td>S/ ${costo.toFixed(2)}</td>
          <td>S/ ${precio.toFixed(2)}</td>
          <td class="${utilidad < 0 ? 'text-danger' : 'text-success'}">S/ ${utilidad.toFixed(2)}</td>
          <td>${p.estado}</td>
        </tr>`;
    });

    html += `
          </tbody>
        </table>
      </div>`;
  }

  html += `</div></div></div>`;
  contenedor.innerHTML = html;
}


///////////////////////////////////////////////////////////////////////////////////
// pequeño helper para evitar inyección básica en texto
function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
</script>

<a href="index.php" class="btn btn-secondary mt-3">
    <i class="bi bi-arrow-left-circle"></i> Volver
</a>

<?php include "includes/footer.php"; ?>
