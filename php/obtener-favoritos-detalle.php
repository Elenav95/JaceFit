<?php
// el script obtiene la lista de productos favoritos del usuario mediante un cruce de tablas
// sirve para mostrar los detalles de los productos guardados y los devuelve en formato json

// se configuran medidas de seguridad para las cookies de la sesión activa
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para identificar al usuario logueado
session_start();

// establece el formato de respuesta como objeto json
header('Content-Type: application/json');

// verifica si el usuario tiene una sesión iniciada para mostrar sus favoritos
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "favoritos" => []]);
    exit();
}

// vincula el archivo de conexión con la base de datos
include("conexion.php");

try {
    // realiza una consulta join para traer los datos del producto junto con la tabla de favoritos
    $stmt = $conexion->prepare("
        SELECT p.id, p.nombre, p.precio, p.imagen
        FROM favoritos f
        JOIN productos p ON f.producto_id = p.id
        WHERE f.usuario_id = ?
        ORDER BY f.fecha DESC
    ");
    // se ejecuta la búsqueda filtrando por el id del usuario actual
    $stmt->execute([$_SESSION["id"]]);
    // obtiene todos los registros coincidentes de la base de datos
    $favoritos = $stmt->fetchAll();

    // muestra la respuesta exitosa con el arreglo de favoritos incluido
    echo json_encode(["success" => true, "favoritos" => $favoritos]);
} catch (PDOException $e) {
    // captura errores de pdo y retorna una lista vacía para evitar fallos en la interfaz
    echo json_encode(["success" => false, "favoritos" => []]);
}
