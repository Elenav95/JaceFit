<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "favoritos" => []]);
    exit();
}

include("conexion.php");

try {
    // JOIN entre favoritos y productos para obtener datos completos
    $stmt = $conexion->prepare("
        SELECT p.id, p.nombre, p.precio, p.imagen
        FROM favoritos f
        JOIN productos p ON f.producto_id = p.id
        WHERE f.usuario_id = ?
        ORDER BY f.fecha DESC
    ");
    $stmt->execute([$_SESSION["id"]]);
    $favoritos = $stmt->fetchAll();

    echo json_encode(["success" => true, "favoritos" => $favoritos]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "favoritos" => []]);
}
