<?php
include "includes/header.php";
include "conexion.php";

if (!isset($_GET['id'])) {
    header("Location: caja.php");
    exit();
}

$id = intval($_GET['id']);

// Procesar actualización
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tipo = $_POST['tipo'];
    $monto = $_POST['monto'];
    $descripcion = $_POST['descripcion'];

    $sql = "UPDATE caja SET tipo=?, monto=?, descripcion=? WHERE id=?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("sdsi", $tipo, $monto, $descripcion, $id);

    if ($stmt->execute()) {
        echo "<div class='alert alert-success text-center'>Movimiento actualizado correctamente</div>";
    } else {
        echo "<div class='alert alert-danger text-center'>Error al actualizar: " . $stmt->error . "</div>";
    }
}

// Obtener datos del movimiento
$res = $conexion->query("SELECT * FROM caja WHERE id=$id");
$mov = $res->fetch_assoc();
?>

<div class="container mt-4">
    <h2 class="mb-4">Editar Movimiento</h2>

    <div class="card shadow">
        <div class="card-body">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <option value="ingreso" <?= $mov['tipo']=='ingreso'?'selected':'' ?>>Ingreso</option>
                        <option value="egreso" <?= $mov['tipo']=='egreso'?'selected':'' ?>>Egreso</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Monto (S/)</label>
                    <input type="number" step="0.01" name="monto" class="form-control" value="<?= $mov['monto'] ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" class="form-control" rows="2" required><?= $mov['descripcion'] ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">💾 Actualizar</button>
                <a href="caja.php" class="btn btn-secondary">↩ Volver</a>
            </form>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
