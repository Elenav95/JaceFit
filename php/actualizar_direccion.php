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

$direccion     = trim($_POST["direccion"] ?? "");
$codigo_postal = trim($_POST["codigo_postal"] ?? "");
$ciudad        = trim($_POST["ciudad"] ?? "");
$provincia     = trim($_POST["provincia"] ?? "");

try {
    $stmt = $conexion->prepare("
        UPDATE usuarios 
        SET direccion = ?, codigo_postal = ?, ciudad = ?, provincia = ? 
        WHERE id = ?
    ");
    $stmt->execute([
        $direccion,
        $codigo_postal,
        $ciudad,
        $provincia,
        $_SESSION["id"]
    ]);

    echo json_encode(["success" => true, "message" => "Dirección guardada correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error al guardar: " . $e->getMessage()]);
}
?>
