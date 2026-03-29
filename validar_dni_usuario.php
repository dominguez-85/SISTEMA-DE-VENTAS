<?php
include "conexion.php";

$response = ["existe" => false];

if (isset($_GET['dni'])) {
    $dni = trim($_GET['dni']);
    $stmt = $conexion->prepare("SELECT id FROM personas WHERE dni = ? LIMIT 1");
    $stmt->bind_param("s", $dni);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) $response["existe"] = true;
    $stmt->close();
}

if (isset($_GET['usuario'])) {
    $usuario = strtoupper(trim($_GET['usuario']));
    $stmt = $conexion->prepare("SELECT id FROM personas WHERE usuario = ? LIMIT 1");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows > 0) $response["existe"] = true;
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode($response);
?>
