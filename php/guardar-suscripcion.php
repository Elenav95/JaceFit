<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

header('Content-Type: application/json');

// comprobar que el usuario está logueado
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "error" => "no_sesion"]);
    exit();
}

include("conexion.php");

// se recogen los datos enviados desde el JS
$datos   = json_decode(file_get_contents('php://input'), true);
$plan_id = isset($datos['plan_id']) ? (int)$datos['plan_id'] : 0;

if (!$plan_id) {
    echo json_encode(["success" => false, "message" => "Plan no válido"]);
    exit();
}

try {
    // comprobar que el plan existe
    $check = $conexion->prepare("SELECT id, nombre FROM planes WHERE id = ? AND activo = 1");
    $check->execute([$plan_id]);
    $plan = $check->fetch();

    if (!$plan) {
        echo json_encode(["success" => false, "message" => "Plan no encontrado"]);
        exit();
    }

    // actualizar el plan_id del usuario
    $stmt = $conexion->prepare("UPDATE usuarios SET plan_id = ? WHERE id = ?");
    $stmt->execute([$plan_id, $_SESSION["id"]]);

    // guardar el plan en la sesión
    $_SESSION["plan_id"] = $plan_id;

    echo json_encode([
        "success" => true,
        "message" => "Suscripción {$plan['nombre']} activada correctamente"
    ]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
