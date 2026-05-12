<?php
// este script permite al usuario cambiar su contraseña actual por una nueva tras verificar su identidad
// valida las credenciales y actualiza el hash en la base de datos de forma segura

// se configuran las directivas de seguridad para las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para acceder a los datos del usuario logueado
session_start();

// establece el tipo de respuesta como json
header('Content-Type: application/json');

// verifica si el usuario está autenticado antes de proceder
if (!isset($_SESSION["id"])) {
    echo json_encode(["success" => false, "message" => "No autorizado"]);
    exit();
}

// incluye el archivo de conexión a la base de datos
include("conexion.php");

// captura las contraseñas enviadas desde el formulario mediante post
$password_actual    = $_POST["password_actual"] ?? "";
$password_nueva     = $_POST["password_nueva"] ?? "";
$password_confirmar = $_POST["password_confirmar"] ?? "";

// comprueba que ningún campo obligatorio esté vacío
if (empty($password_actual) || empty($password_nueva) || empty($password_confirmar)) {
    echo json_encode(["success" => false, "message" => "Todos los campos son obligatorios"]);
    exit();
}

// valida que la nueva contraseña y su confirmación sean idénticas
if ($password_nueva !== $password_confirmar) {
    echo json_encode(["success" => false, "message" => "Las contraseñas nuevas no coinciden"]);
    exit();
}

// se verifica que la contraseña tenga una longitud mínima de seguridad
if (strlen($password_nueva) < 6) {
    echo json_encode(["success" => false, "message" => "Mínimo 6 caracteres"]);
    exit();
}

try {
    // obtiene la contraseña actual cifrada desde la base de datos
    $stmt = $conexion->prepare("SELECT password FROM usuarios WHERE id = ?");
    $stmt->execute([$_SESSION["id"]]);
    $usuario = $stmt->fetch();

    // comprueba si la contraseña actual proporcionada coincide con la almacenada
    if (!$usuario || !password_verify($password_actual, $usuario["password"])) {
        echo json_encode(["success" => false, "message" => "La contraseña actual es incorrecta"]);
        exit();
    }

    // genera un nuevo hash seguro para la clave elegida
    $nuevo_hash = password_hash($password_nueva, PASSWORD_DEFAULT);
    // actualiza el registro del usuario con la nueva contraseña cifrada
    $stmt = $conexion->prepare("UPDATE usuarios SET password = ? WHERE id = ?");
    $stmt->execute([$nuevo_hash, $_SESSION["id"]]);

    // muestra el mensaje de confirmación en caso de éxito
    echo json_encode(["success" => true, "message" => "Contraseña cambiada correctamente"]);
} catch (PDOException $e) {
    // captura posibles errores de pdo y devuelve la descripción del fallo
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}
