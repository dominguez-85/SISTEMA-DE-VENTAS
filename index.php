<?php include "includes/header.php"; ?>

<div class="container-fluid">  
     <style>
        body {
            display: flex;
            min-height: 100vh;
        }
        .container {
            flex-grow: 1;
            padding: 25px;
        }
    </style>

    <h2 class="mb-4">Panel de control</h2>

    <div class="row g-4">

        <!-- Venta -->
        <div class="col-md-3">
            <div class="card text-white bg-primary shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-cart-check display-4"></i>
                    <h5 class="card-title mt-2">Ventas</h5>
                    <p class="card-text small">Realizar una venta</p>
                </div>
                <div class="card-footer text-center">
                    <a href="ventas.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Productos -->
        <div class="col-md-3">
            <div class="card text-white bg-success shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-box-seam display-4"></i>
                    <h5 class="card-title mt-2">Productos</h5>
                    <p class="card-text small">Ver inventario</p>
                </div>
                <div class="card-footer text-center">
                    <a href="productos.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Clientes -->
        <div class="col-md-3">
            <div class="card text-white bg-info shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4"></i>
                    <h5 class="card-title mt-2">Clientes</h5>
                    <p class="card-text small">Administrar clientes</p>
                </div>
                <div class="card-footer text-center">
                    <a href="clientes.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Caja -->
        <div class="col-md-3">
            <div class="card text-white bg-warning shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-cash-coin display-4"></i>
                    <h5 class="card-title mt-2">Caja</h5>
                    <p class="card-text small">Movimientos de efectivo</p>
                </div>
                <div class="card-footer text-center">
                    <a href="caja.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Reportes -->
        <div class="col-md-3">
            <div class="card text-white bg-secondary shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-graph-up display-4"></i>
                    <h5 class="card-title mt-2">Reportes</h5>
                    <p class="card-text small">Análisis de ventas</p>
                </div>
                <div class="card-footer text-center">
                    <a href="reportes.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>

        <!-- Configuración Empresa (solo admin) -->
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <div class="col-md-3">
            <div class="card text-white bg-dark shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-building display-4"></i>
                    <h5 class="card-title mt-2">Empresa</h5>
                    <p class="card-text small">Datos de la empresa</p>
                </div>
                <div class="card-footer text-center">
                    <a href="editar_empresa.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Personas (solo admin) -->
        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
        <div class="col-md-3">
            <div class="card text-white bg-danger shadow h-100">
                <div class="card-body text-center">
                    <i class="bi bi-person-lines-fill display-4"></i>
                    <h5 class="card-title mt-2">Personas</h5>
                    <p class="card-text small">Administrar usuarios</p>
                </div>
                <div class="card-footer text-center">
                    <a href="personas.php" class="btn btn-light btn-sm">Entrar</a>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>