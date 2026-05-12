<?php
//el script sirve para alternar el estado de favorito de un producto para un usuario
// comprueba si el producto ya está guardado para añadirlo o eliminarlo según corresponda

// define parámetros de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// verifica que el usuario tenga una sesión activa antes de operar
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "error" => "no_sesion"]);
    exit();
}

// se vincula el archivo de conexión con la base de datos
include("conexion.php");

// captura y decodifica el objeto json recibido desde el cliente
$datos       = json_decode(file_get_contents('php://input'), true);
// inicializa la variable del id de producto asegurando un valor entero
$producto_id = isset($datos['producto_id']) ? (int)$datos['producto_id'] : 0;

// valida que el identificador del producto sea correcto
if (!$producto_id) {
    echo json_encode(["success" => false, "message" => "Producto no válido"]);
    exit();
}

try {
    // consulta si el producto ya se encuentra en la tabla de favoritos del usuario
    $check = $conexion->prepare("SELECT id FROM favoritos WHERE usuario_id = ? AND producto_id = ?");
    $check->execute([$_SESSION["id"], $producto_id]);
    $existe = $check->fetch();

    if ($existe) {
        // se elimina el producto de favoritos si ya existía previamente
        $stmt = $conexion->prepare("DELETE FROM favoritos WHERE usuario_id = ? AND producto_id = ?");
        $stmt->execute([$_SESSION["id"], $producto_id]);
        // indica mediante json que el producto ya no es favorito
        echo json_encode(["success" => true, "favorito" => false]);
    } else {
        // inserta un nuevo registro en favoritos en caso de no existir
        $stmt = $conexion->prepare("INSERT INTO favoritos (usuario_id, producto_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION["id"], $producto_id]);
        // muestra que el producto ha sido añadido correctamente
        echo json_encode(["success" => true, "favorito" => true]);
    }
} catch (PDOException $e) {
    // captura excepciones de la base de datos y muestra el mensaje de error
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
