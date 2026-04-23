<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

include("conexion.php");

try {
    $stmt = $conexion->prepare("SELECT id, fecha, estado, total, productos FROM pedidos WHERE usuario_id = ? ORDER BY fecha DESC");
    $stmt->execute([$_SESSION["id"]]);
    $pedidos = $stmt->fetchAll();

    echo json_encode(["success" => true, "pedidos" => $pedidos]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}