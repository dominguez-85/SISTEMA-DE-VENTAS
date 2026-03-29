<?php
session_start();

// VERIFICAR QUE SEA ADMINISTRADOR
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$rol = $_SESSION['rol'] ?? 'usuario';
$usuario = $_SESSION['usuario'] ?? 'Usuario';

include "conexion.php";

// Detectar página actual para el sidebar
$pagina_actual = basename($_SERVER['PHP_SELF']);

$result = $conexion->query("SELECT * FROM personas ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        /* 🔹 SIDEBAR ESTILO UNIFORME */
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

        .sidebar .user {
            text-align: center;
            font-size: 0.9em;
            color: #bdbdbd;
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

        .sidebar .logout {
            margin-top: auto;
            background-color: #dc3545;
            text-align: center;
        }

        /* 🔹 CONTENIDO PRINCIPAL */
        .content {
            flex-grow: 1;
            padding: 25px;
        }
    </style>
</head>
<body>

<!-- 🔹 SIDEBAR ACTUALIZADO -->
<div class="sidebar">
    <h4>BN SAC</h4>
    <div class="user"><i class="bi bi-person-circle"></i>admin</div>

    <a href="index.php" class="<?= $pagina_actual=='index.php'?'active':'' ?>"><i class="bi bi-house"></i> Inicio</a>
    <a href="ventas.php" class="<?= $pagina_actual=='ventas.php'?'active':'' ?>"><i class="bi bi-cart-check"></i> Ventas</a>
    <a href="productos.php" class="<?= $pagina_actual=='productos.php'?'active':'' ?>"><i class="bi bi-box-seam"></i> Productos</a>
    <a href="clientes.php" class="<?= $pagina_actual=='clientes.php'?'active':'' ?>"><i class="bi bi-people"></i> Clientes</a>
    <a href="caja.php" class="<?= $pagina_actual=='caja.php'?'active':'' ?>"><i class="bi bi-cash-coin"></i> Caja</a>
    <a href="personas.php" class="<?= $pagina_actual=='personas.php'?'active':'' ?>"><i class="bi bi-person-lines-fill"></i> Personas</a>
    <a href="reportes.php" class="<?= $pagina_actual=='reportes.php'?'active':'' ?>"><i class="bi bi-journal-text"></i> Reportes</a>

    <a href="logout.php" class="logout text-white"><i class="bi bi-box-arrow-right"></i> Salir</a>
</div>


<!-- 🔹 CONTENIDO PRINCIPAL -->
<div class="content">
    <h2 class="mb-4">Usuarios Registrados</h2>

    <div class="card shadow">
        <div class="card-header bg-info text-white">
            Lista de Usuarios
        </div>
        <div class="card-body">
            <a href="registrar_persona.php" class="btn btn-primary mb-3">➕ Registrar Nuevo</a>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombres</th>
                        <th>Apellidos</th>
                        <th>DNI</th>
                        <th>Teléfono</th>
                        <th>Correo</th>
                        <th>Estado</th>
                        <th>Fecha Ingreso</th>
                        <th>Usuario</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['nombres'] ?></td>
                        <td><?= $row['apellidos'] ?></td>
                        <td><?= $row['dni'] ?></td>
                        <td><?= $row['telefono'] ?></td>
                        <td><?= $row['correo'] ?></td>
                        <td><?= $row['estado'] ?></td>
                        <td><?= $row['fecha_ingreso'] ?></td>
                        <td><?= $row['usuario'] ?></td>
                        <td><?= $row['rol'] ?></td>
                        <td>
                            <a href="editar_persona.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">✏</a>
                            <a href="eliminar_persona.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Seguro que deseas eliminar esta persona?');">🗑</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

    <a href="index.php" class="btn btn-secondary mt-3">⬅ Volver</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
