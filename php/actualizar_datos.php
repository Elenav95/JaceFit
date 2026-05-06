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

$nombre    = trim($_POST["nombre"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$email     = trim($_POST["email"] ?? "");
$telefono  = trim($_POST["telefono"] ?? "");

if (empty($nombre) || empty($email)) {
    echo json_encode(["success" => false, "message" => "Nombre y email son obligatorios"]);
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Email inválido"]);
    exit();
}

try {
    // comprobar que el email no lo tenga otro usuario
    $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $check->execute([$email, $_SESSION["id"]]);
    if ($check->fetch()) {
        echo json_encode(["success" => false, "message" => "Ese email ya está en uso"]);
        exit();
    }

    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, apellidos = ?, email = ?, telefono = ? WHERE id = ?");
    $stmt->execute([$nombre, $apellidos, $email, $telefono, $_SESSION["id"]]);

    // actualizar sesión
    $_SESSION["nombre"] = $nombre;
    $_SESSION["email"]  = $email;

    echo json_encode(["success" => true, "message" => "Datos actualizados correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error al actualizar: " . $e->getMessage()]);
}
?>
