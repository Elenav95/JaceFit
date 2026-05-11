<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

// Solo usuarios logueados pueden hacer pedidos
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "error" => "no_sesion"]);
    exit();
}

include("conexion.php");

// Recogemos los datos enviados desde el JS
$datos     = json_decode(file_get_contents('php://input'), true);
$total     = isset($datos['total'])     ? (float)$datos['total']     : 0;
$direccion = isset($datos['direccion']) ? trim($datos['direccion'])   : '';

if ($total <= 0) {
    echo json_encode(["success" => false, "message" => "Pedido no válido"]);
    exit();
}

try {
    // Guardamos el pedido en la BD
    $stmt = $conexion->prepare("
        INSERT INTO pedidos (usuario_id, total, direccion) 
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$_SESSION["id"], $total, $direccion]);

    // Devolvemos el ID del pedido creado
    $pedidoId = $conexion->lastInsertId();

    echo json_encode([
        "success"   => true,
        "pedido_id" => $pedidoId,
        "message"   => "Pedido guardado correctamente"
    ]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
