<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false]);
    exit();
}

include("conexion.php");

$stmt = $conexion->prepare("SELECT nombre, apellidos, email, telefono, direccion FROM usuarios WHERE id = ?");
$stmt->execute([$_SESSION["id"]]);
$usuario = $stmt->fetch();

if ($usuario) {
    echo json_encode([
        "success" => true,
        "usuario" => $usuario
    ]);
} else {
    echo json_encode(["success" => false]);
}
