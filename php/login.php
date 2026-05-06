<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

if (isset($_SESSION["id"])) {
    header("location: ../perfil.html");
    exit();
}

include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $correo   = trim($_POST["correo"] ?? "");
    $password = $_POST["password"] ?? "";

    if (empty($correo) || empty($password)) {
        header("location: ../login.html?error=campos");
        exit();
    }

    $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = ?");
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($password, $usuario["password"])) {

        $_SESSION["id"]     = $usuario["id"];
        $_SESSION["nombre"] = $usuario["nombre"];
        $_SESSION["email"]  = $usuario["email"];
        $_SESSION["rol"]    = $usuario["rol"];

        if ($usuario["rol"] === "admin") {
            header("location: ../admin/index.php");
        } else {
            header("location: ../perfil.html");
        }
        exit();
    } else {
        header("location: ../login.html?error=credenciales");
        exit();
    }
} else {
    header("location: ../login.html");
    exit();
}
?>
