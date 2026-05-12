<?php
// el script obtiene los datos del perfil del usuario logueado desde la base de datos
// sirve para enviar la información personal al cliente en formato json para su visualización

// aplica configuraciones de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para identificar al usuario activo
session_start();

// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// verifica si existe una sesión activa antes de realizar la consulta
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false]);
    exit();
}

// incluye el archivo con la conexión a la base de datos pdo
include("conexion.php");

// prepara la consulta sql para seleccionar los campos del perfil mediante el id
$stmt = $conexion->prepare("
    SELECT nombre, apellidos, email, telefono, 
            direccion, codigo_postal, ciudad, provincia 
    FROM usuarios 
    WHERE id = ?
");
// ejecuta la sentencia pasando el identificador guardado en la sesión
$stmt->execute([$_SESSION["id"]]);
// captura el resultado de la base de datos
$usuario = $stmt->fetch();

// comprueba si el usuario existe y muestra los datos en la respuesta
if ($usuario) {
    echo json_encode([
        "success" => true,
        "usuario" => $usuario
    ]);
} else {
    // retorna un estado de fallo si no se encuentra el registro
    echo json_encode(["success" => false]);
}
