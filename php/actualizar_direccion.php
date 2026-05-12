<?php
// el código sirve para actualizar los datos de domicilio del usuario en la base de datos
// se procesan los campos de dirección recibidos por post y se guardan mediante una consulta preparada

// se configuran las directivas de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// se establece el encabezado para responder en formato json
header('Content-Type: application/json');

// se verifica si el usuario ha iniciado sesión para permitir la actualización
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

// se vincula el archivo que contiene la conexión pdo
include("conexion.php");

// se obtienen y limpian los datos de dirección provenientes del formulario
$direccion     = trim($_POST["direccion"] ?? "");
$codigo_postal = trim($_POST["codigo_postal"] ?? "");
$ciudad         = trim($_POST["ciudad"] ?? "");
$provincia      = trim($_POST["provincia"] ?? "");

try {
    // se prepara la sentencia sql para actualizar el domicilio del usuario actual
    $stmt = $conexion->prepare("
        UPDATE usuarios 
        SET direccion = ?, codigo_postal = ?, ciudad = ?, provincia = ? 
        WHERE id = ?
    ");

    // se ejecuta la sentencia pasando los valores capturados y el id de sesión
    $stmt->execute([
        $direccion,
        $codigo_postal,
        $ciudad,
        $provincia,
        $_SESSION["id"]
    ]);

    echo json_encode(["success" => true, "message" => "Dirección guardada correctamente"]);
} catch (PDOException $e) {
    // se captura cualquier excepción y se retorna el mensaje de error correspondiente
    echo json_encode(["success" => false, "message" => "Error al guardar: " . $e->getMessage()]);
}
