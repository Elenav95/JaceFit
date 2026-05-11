<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

// Solo el admin puede usar este endpoint
if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "admin") {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

include("conexion.php");

$datos  = json_decode(file_get_contents('php://input'), true);
$id     = isset($datos['id'])     ? (int)$datos['id']       : 0;
$precio = isset($datos['precio']) ? (float)$datos['precio'] : 0;
$stock  = isset($datos['stock'])  ? (int)$datos['stock']    : 0;

if (!$id || $precio < 0 || $stock < 0) {
    echo json_encode(["success" => false, "message" => "Datos no válidos"]);
    exit();
}

try {
    $stmt = $conexion->prepare("UPDATE productos SET precio = ?, stock = ? WHERE id = ?");
    $stmt->execute([$precio, $stock, $id]);

    echo json_encode(["success" => true, "message" => "Producto actualizado correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
