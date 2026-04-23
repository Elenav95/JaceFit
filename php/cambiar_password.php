<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

include("conexion.php");

$password_actual = $_POST["password_actual"] ?? "";
$password_nueva = $_POST["password_nueva"] ?? "";

if (empty($password_actual) || empty($password_nueva)) {
    echo json_encode(["success" => false, "message" => "Todos los campos son obligatorios"]);
    exit();
}

try {
    $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION["id"]]);
    $usuario = $stmt->fetch();

    if (!$usuario || !password_verify($password_actual, $usuario["password"])) {
        echo json_encode(["success" => false, "message" => "La contraseña actual es incorrecta"]);
        exit();
    }

    $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
    $stmt = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
    $stmt->execute([$nuevo_hash, $_SESSION["id"]]);

    echo json_encode(["success" => true, "message" => "Contraseña cambiada correctamente"]);
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Error al cambiar contraseña: " . $e->getMessage()]);
}