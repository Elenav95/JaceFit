<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "error" => "no_sesion"]);
    exit();
}

include("conexion.php");

$datos       = json_decode(file_get_contents('php://input'), true);
$producto_id = isset($datos['producto_id']) ? (int)$datos['producto_id'] : 0;

if (!$producto_id) {
    echo json_encode(["success" => false, "message" => "Producto no válido"]);
    exit();
}

try {
    // Comprueba si ya existe en favoritos
    $check = $conexion->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ?");
    $check->execute([$_SESSION["id"], $producto_id]);
    $existe = $check->fetch();

    if ($existe) {
        // Si existe lo elimina
        $stmt = $conexion->prepare("DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?");
        $stmt->execute([$_SESSION["id"], $producto_id]);
        echo json_encode(["success" => true, "favorito" => false]);
    } else {
        // Si no existe lo añade
        $stmt = $conexion->prepare("INSERT INTO favoritos (usuario_id, producto_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION["id"], $producto_id]);
        echo json_encode(["success" => true, "favorito" => true]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
