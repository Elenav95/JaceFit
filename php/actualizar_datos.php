<?php
// este script sirve para actualizar la información personal del usuario en la base de datos
// se validan los datos recibidos por post y se actualizan tanto la base de datos como la sesión activa

// se configuran las cookies de sesión para mejorar la seguridad del sitio
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// se define el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// se comprueba si existe una sesión activa para autorizar la operación
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

// se incluye el archivo de conexión a la base de datos mysql
include("conexion.php");

// se recogen y limpian los espacios en blanco de los datos enviados
$nombre    = trim($_POST["nombre"] ?? "");
$apellidos = trim($_POST["apellidos"] ?? "");
$email     = trim($_POST["email"] ?? "");
$telefono  = trim($_POST["telefono"] ?? "");

// se verifica que los campos obligatorios no estén vacíos
if (empty($nombre) || empty($email)) {
    echo json_encode(["success" => false, "message" => "Nombre y email son obligatorios"]);
    exit();
}

// se valida que el formato del correo electrónico sea correcto
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["success" => false, "message" => "Email inválido"]);
    exit();
}

try {
    // se verifica que el nuevo email no pertenezca ya a otro usuario diferente
    $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ? AND id != ?");
    $check->execute([$email, $_SESSION["id"]]);
    if ($check->fetch()) {
        echo json_encode(["success" => false, "message" => "Ese email ya está en uso"]);
        exit();
    }

    // se actualizan los datos en la tabla usuarios mediante una sentencia preparada
    $stmt = $conexion->prepare("UPDATE usuarios SET nombre = ?, apellidos = ?, email = ?, telefono = ? WHERE id = ?");
    $stmt->execute([$nombre, $apellidos, $email, $telefono, $_SESSION["id"]]);

    // se actualizan los datos de la sesión para que los cambios se vean reflejados de inmediato
    $_SESSION["nombre"] = $nombre;
    $_SESSION["email"]  = $email;

    echo json_encode(["success" => true, "message" => "Datos actualizados correctamente"]);
} catch (PDOException $e) {
    // se captura el error y se devuelve un mensaje en caso de fallo en la base de datos
    echo json_encode(["success" => false, "message" => "Error al actualizar: " . $e->getMessage()]);
}
