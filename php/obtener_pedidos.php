<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

include("conexion.php");

try {
    // Comprobar si la tabla pedidos existe
    $tablas = $conexion->query("SHOW TABLES LIKE 'pedidos'")->fetchAll();

    if (empty($tablas)) {
        // La tabla no existe aún, se devuelve array vacio
        echo json_encode(["success" => true, "pedidos" => []]);
        exit();
    }

    $stmt = $conexion->prepare("
        SELECT id, fecha, estado, total 
        FROM pedidos 
        WHERE usuario_id = ? 
        ORDER BY fecha DESC
    ");
    $stmt->execute([$_SESSION["id"]]);
    $pedidos = $stmt->fetchAll();

    echo json_encode(["success" => true, "pedidos" => $pedidos]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
?>
