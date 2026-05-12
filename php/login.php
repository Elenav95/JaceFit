<?php
// este script gestiona el inicio de sesión de los usuarios en la plataforma
// verifica las credenciales introducidas y redirige según el rol asignado al usuario

// se aplican ajustes de seguridad a las cookies de sesión
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
// inicia la sesión para gestionar el acceso del usuario
session_start();

// redirige al perfil si el usuario ya ha iniciado sesión previamente
if (isset($_SESSION["id"])) {
    header("location: ../perfil.html");
    exit();
}

// incluye el archivo de conexión a la base de datos pdo
include("conexion.php");

// verifica que la petición se haya realizado mediante el método post
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // captura y limpia los datos del formulario de acceso
    $correo   = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    // comprueba que los campos obligatorios no se hayan enviado vacíos
    if (empty($correo) || empty($password)) {
        header("location: ../login.html?error=campos");
        exit();
    }

    // busca al usuario en la base de datos a través de su correo electrónico
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    // verifica si el usuario existe y si la contraseña coincide con el hash guardado
    if ($usuario && password_verify($password, $usuario["password"])) {

        // guarda la información relevante del usuario en variables de sesión
        $_SESSION["id"]     = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["email"]  = $usuario["email"];
        $_SESSION["rol"]    = $usuario["rol"];

        // gestiona el redireccionamiento específico según si el usuario es administrador o cliente
        if ($usuario["rol"] === "admin") {
            header("location: ../admin/index.php");
        } else {
            header("location: ../perfil.html");
        }
        exit();
    } else {
        // redirige con un parámetro de error si las credenciales son incorrectas
        header("location: ../login.html?error=credenciales");
        exit();
    }
} else {
    // envía al formulario de acceso si se intenta entrar al script directamente
    header("location: ../login.html");
    exit();
}
