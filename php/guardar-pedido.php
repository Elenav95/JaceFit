<?php
//  sirve para registrar un nuevo pedido en la base de datos tras recibir los datos del carrito
// procesa el importe total junto a la dirección de entrega y devuelve el identificador del registro creado

// define configuraciones de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para identificar al usuario activo
session_start();

// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// verifica que el usuario esté autenticado antes de procesar la compra
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "error" => "no_sesion"]);
    exit();
}

// incluye el archivo de conexión a la base de datos pdo
include("conexion.php");

// captura y decodifica los datos enviados en el cuerpo de la petición
$datos     = json_decode(file_get_contents('php://input'), true);
// inicializa las variables de total y dirección con los valores recibidos
$total     = isset($datos['total'])     ? (float)$datos['total']     : 0;
$direccion = isset($datos['direccion']) ? trim($datos['direccion'])   : '';

// valida que el importe total del pedido sea mayor que cero
if ($total <= 0) {
    echo json_encode(["success" => false, "message" => "Pedido no válido"]);
    exit();
}

try {
    // prepara la consulta sql para insertar el pedido en la tabla correspondiente
    $stmt = $conexion->prepare("
        INSERT INTO pedidos (usuario_id, total, direccion) 
        VALUES (?, ?, ?)
    ");
    // ejecuta la inserción con los datos de sesión y del formulario
    $stmt->execute([$_SESSION["id"], $total, $direccion]);

    // recupera el identificador único generado para el nuevo pedido
    $pedidoId = $conexion->lastInsertId();

    // devuelve una respuesta de éxito con el id del pedido en formato json
    echo json_encode([
        "success"   => true,
        "pedido_id" => $pedidoId,
        "message"   => "Pedido guardado correctamente"
    ]);
} catch (PDOException $e) {
    // captura errores de ejecución y muestra el mensaje de fallo obtenido
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
