<?php
// configuración segura de la sesión, las tres líneas antes de session start() protegen la cookie de sesión en entorno https
ini_set('session.cookie_secure', 1); // cookie solo se envia por https
ini_set('session.cookie_httponly', 1); // no se puede acceder a la cookie desde JS
ini_set('session.cookie_samesite', 'Lax'); // la coockie solo se envía en peticiones del mismo sitio

// inicia o reanuda la sesión PHP
// a partir de aquí $_SESSION contiene los datos del usuario logueado
session_start();

// RESPUESTA: le dice al navegador que la respuesta es JSON, no HTML
header('Content-Type: application/json');

// VERIFICACIÓN DE SESIÓN
// compueba que el usuario está logueado, el id se guardo al hacer login
if (!isset($_SESSION["id"])) {
    // si no hay sesión activa se devuelve error y se para la ejecución
    echo json_encode(["success" => false]);
    exit();
}

// CONEXIÓN A LA BASE DE DATOS
// a partir de aquí $conexion se usa para hacer consultas a la BD
include("conexion.php");

try {
    // Primera consulta: se comprueba si el usuario tiene plan_id asignado
    $check = $conexion->prepare("SELECT plan_id FROM usuarios WHERE id = ?");
    $check->execute([$_SESSION["id"]]);
    $usuario = $check->fetch();

    // Se comprueba si plan_id es 0 o null no tiene suscripción
    if (!$usuario || !$usuario['plan_id']) {
        echo json_encode(["success" => true, "plan" => null]);
        exit();
    }

    // Segunda consulta: si tiene plan lo buscamos usando el plan_id del usuario
    $stmt = $conexion->prepare("
        SELECT p.nombre, p.precio, p.caracteristicas
        FROM planes p
        WHERE p.id = ?
    ");
    $stmt->execute([$usuario['plan_id']]);
    $plan = $stmt->fetch();

    // respuesta final, se deuelve el plan encontrado
    echo json_encode(["success" => true, "plan" => $plan ?: null]);
} catch (PDOException $e) {
    // manejo de errores, si hay error en la BD
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
