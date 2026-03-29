<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}

$rol = $_SESSION['rol'] ?? 'usuario';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BN SAC - Sistema de Ventas</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
        }
        .sidebar {
            height: 100vh;
            background: #343a40;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            display: block;
            padding: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .sidebar a:hover {
            background: #495057;
        }
        .sidebar a.active {
            background: #b28f5fff;
            font-weight: bold;
            border-left: 4px solid #b28f5fff;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        .badge-rol {
            font-size: 0.7em;
            padding: 3px 8px;
            border-radius: 10px;
        }
        .badge-admin {
            background: #dc3545;
            color: white;
        }
        .badge-user {
            background: #28a745;
            color: white;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center">BN SAC</h4>
        <p class="text-center small mb-1">👤 <?php echo $_SESSION['usuario']; ?></p>
        <p class="text-center small mb-3">
            <span class="badge badge-rol <?php echo ($rol === 'admin') ? 'badge-admin' : 'badge-user'; ?>">
                <?php echo ($rol === 'admin') ? 'Administrador' : 'Usuario'; ?>
            </span>
        </p>

        <div class="text-center mb-3">
            <a href="logout.php" class="btn btn-sm btn-danger">Salir</a>
        </div>

        <a href="index.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : ''; ?>">
            <i class="bi bi-house"></i> Inicio
        </a>

        <a href="ventas.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'ventas.php') ? 'active' : ''; ?>">
            <i class="bi bi-cart-check"></i> Ventas
        </a>

        <a href="productos.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'productos.php') ? 'active' : ''; ?>">
            <i class="bi bi-box-seam"></i> Productos
        </a>

        <a href="clientes.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'clientes.php') ? 'active' : ''; ?>">
            <i class="bi bi-people"></i> Clientes
        </a>

        <!-- SOLO ADMIN VE CAJA -->
        <?php if ($rol === 'admin'): ?>
            <a href="caja.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'caja.php') ? 'active' : ''; ?>">
                <i class="bi bi-cash-coin"></i> Caja
            </a>
        <?php endif; ?>

        <!-- SOLO ADMIN VE PERSONAS -->
       <?php if ($rol === 'admin'): ?>
    <a href="personas.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'personas.php') ? 'active' : ''; ?>">
        <i class="bi bi-person-lines-fill"></i> Personas
    </a>
      <?php endif; ?>

<a href="reportes.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'reportes.php') ? 'active' : ''; ?>">
    <i class="bi bi-journal-text"></i> Reportes
</a>

<?php if ($rol === 'admin'): ?>
    <li><a href="backup.php" target="_blank">💾Backup</a></li>
    <li><a href="restore.php">♻️ Restaurar BD</a></li>
<?php endif; ?>


    </div>

    <!-- Contenido -->
    <div class="content">