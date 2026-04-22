<?php
// Verifica las credenciales del usuario y crea su sesión

session_start();

// Si el usuario ya tiene sesión activa no necesita loguearse de nuevo
if (isset($_SESSION["id"])) {
    header("location: ../index.html");
    exit();
}
include("conexion.php");

// Solo procesamos si el formulario fue enviado
if (!empty($_POST["btnlogin"])) {

    // recogemos y limpiamos los datos del formulario
    // ?? "" devuelve cadena vacía si el campo no existe en el POST
    $correo   = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    // comprobamos que ningún campo llegó vacío
    if (empty($correo) || empty($password)) {
        header("location: ../login.html?error=campos");
        exit();
    }

    //se busca usuario por email
    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();


    // password_verify() compara el texto plano con el hash guardado en BD
    if ($usuario && password_verify($password, $usuario["password"])) {

        // se crea sesión
        $_SESSION["id"]     = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["email"]  = $usuario["email"];
        $_SESSION["rol"]    = $usuario["rol"]; // 'cliente' o 'admin'

        // redirigimos según el rol del usuario

        if ($usuario["rol"] === "admin") {
            header("location: ../admin/index.php");
        } else {
            header("location: ../index.html");
        }
        exit();
    } else {
        // Credenciales incorrectas — no decimos si falló el email o la contraseña
        // Esto es por seguridad, para no dar pistas a posibles atacantes
        header("location: ../login.html?error=credenciales");
        exit();
    }
} else {
    // Si alguien accede directamente a login.php sin enviar el formulario se redirige a login html
    header("location: ../login.html");
    exit();
}
