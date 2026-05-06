<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false]);
    exit();
}

include("conexion.php");

$stmt = $conexion->prepare("
    SELECT nombre, apellidos, email, telefono, 
           direccion, codigo_postal, ciudad, provincia 
    FROM usuarios 
    WHERE id = ?
");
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
?>
