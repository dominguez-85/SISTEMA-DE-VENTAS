<?php
include "includes/header.php";
include "conexion.php";

// Eliminar persona
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conexion->query("DELETE FROM personas WHERE id = $id");
    echo "<div class='alert alert-danger text-center'>🗑️ Persona eliminada correctamente</div>";
}

// Consultar personas
$res = $conexion->query("SELECT * FROM personas ORDER BY id DESC");
?>

<div class="container mt-4">
    <h2 class="mb-4">Gestión de Personas</h2>

    <div class="mb-3">
        <a href="registrar_persona.php" class="btn btn-success">➕ Nueva Persona</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            Lista de Personas
        </div>
        <div class="card-body">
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
                <?php if ($res && $res->num_rows > 0): ?>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= htmlspecialchars($row['nombres']) ?></td>
                            <td><?= htmlspecialchars($row['apellidos']) ?></td>
                            <td><?= $row['dni'] ?></td>
                            <td><?= $row['telefono'] ?></td>
                            <td><?= $row['correo'] ?></td>
                            <td>
                                <span class="badge bg-<?= $row['estado'] == 'activo' ? 'success' : 'secondary' ?>">
                                    <?= ucfirst($row['estado']) ?>
                                </span>
                            </td>
                            <td><?= $row['fecha_ingreso'] ?></td>
                            <td><?= $row['usuario'] ?></td>
                            <td><span class="badge bg-info text-dark"><?= ucfirst($row['rol']) ?></span></td>
                            <td>
                                <a href="editar_persona.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                                <a href="ver_personas.php?eliminar=<?= $row['id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('¿Seguro que deseas eliminar este registro?');">
                                   🗑️ Eliminar
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="11" class="text-center">No hay personas registradas</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
