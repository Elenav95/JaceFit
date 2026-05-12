<?php
// este script obtiene el historial de pedidos del usuario autenticado desde la base de datos
// verifica la existencia de la tabla y devuelve la lista ordenada por fecha de forma descendente

// aplica configuraciones de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para identificar al usuario activo
session_start();

// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// se verifica si el usuario está autenticado antes de consultar los pedidos
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

// incluye el archivo con la conexión a la base de datos
include("conexion.php");

try {
    // se comprueba si la tabla de pedidos existe en el sistema
    $tablas = $conexion->query("SHOW TABLES LIKE 'pedidos'")->fetchAll();

    if (empty($tablas)) {
        // devuelve un arreglo vacío si la tabla no ha sido creada aún
        echo json_encode(["success" => true, "pedidos" => []]);
        exit();
    }

    // prepara la consulta para obtener los campos necesarios del pedido
    $stmt = $conexion->prepare("
        SELECT id, fecha, estado, total 
        FROM pedidos 
        WHERE usuario_id = ? 
        ORDER BY fecha DESC
    ");
    // ejecuta la sentencia filtrando por el identificador de sesión
    $stmt->execute([$_SESSION["id"]]);
    // captura todos los resultados obtenidos de la consulta
    $pedidos = $stmt->fetchAll();

    // envía la lista de pedidos al cliente en formato json
    echo json_encode(["success" => true, "pedidos" => $pedidos]);
} catch (PDOException $e) {
    // captura posibles errores de pdo y muestra el mensaje de fallo
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
