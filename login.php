<?php
session_start();
include("conexion.php");

if (!empty($_POST["btningresar"])) {
    if (!empty($_POST["correo"]) && !empty($_POST["password"])) {
        $correo = $_POST["correo"];
        $password = $_POST["password"];
        
        $sql = $conexion->query("SELECT * FROM usuarios WHERE correo='$correo' AND contraseña='$password'");
        
        if ($datos = $sql->fetch_object()) {
            $_SESSION["id"] = $datos->ID;
            $_SESSION["nombre"] = $datos->nombre;
            header("location: inicio.php");
        } else {
            echo '<div style="color:red;">Acceso denegado. Datos incorrectos.</div>';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Jacefit</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST" action="">
        Correo: <input type="email" name="correo"><br><br>
        Contraseña: <input type="password" name="password"><br><br>
        <input type="submit" value="Entrar" name="btningresar">
    </form>
</body>
</html>