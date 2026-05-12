<?php
// el código  permite que el administrador actualice el precio y el stock de un producto específico
// recibe datos en formato json y modifica la información en la tabla de productos

// aplica configuraciones de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión del usuario actual
session_start();

// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// verifica que el usuario esté identificado y tenga permisos de administrador
if (!isset($_SESSION["id"]) || $_SESSION["rol"] !== "admin") {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

// incluye el archivo con la conexión a la base de datos
include("conexion.php");

// lee y decodifica el cuerpo de la petición json recibida
$datos  = json_decode(file_get_contents('php://input'), true);
// asigna e inicializa las variables de id, precio y stock con los tipos correctos
$id     = isset($datos['id'])     ? (int)$datos['id']       : 0;
$precio = isset($datos['precio']) ? (float)$datos['precio'] : 0;
$stock  = isset($datos['stock'])  ? (int)$datos['stock']    : 0;

// valida que los datos de entrada sean coherentes y no negativos
if (!$id || $precio < 0 || $stock < 0) {
    echo json_encode(["success" => false, "message" => "Datos no válidos"]);
    exit();
}

try {
    // prepara la consulta sql para actualizar precio y stock del producto
    $stmt = $conexion->prepare("UPDATE productos SET precio = ?, stock = ? WHERE id = ?");
    // ejecuta la sentencia con los nuevos valores suministrados
    $stmt->execute([$precio, $stock, $id]);

    // retorna una respuesta de éxito en formato json
    echo json_encode(["success" => true, "message" => "Producto actualizado correctamente"]);
} catch (PDOException $e) {
    // captura errores de pdo y muestra el mensaje del fallo obtenido
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
