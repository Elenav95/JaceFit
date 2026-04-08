<?php
include("conexion.php");

if (!empty($_POST["btnregistrar"])) {
    if (!empty($_POST["nombre"]) && !empty($_POST["correo"]) && !empty($_POST["password"])) {
        
        $nombre = $_POST["nombre"];
        $apellidos = $_POST["apellidos"];
        $correo = $_POST["correo"];
        $password = $_POST["password"]; // Nota: En el futuro deberías usar password_hash()
        
        $sql = $conexion->query("INSERT INTO usuarios (nombre, apellidos, correo, contraseña) VALUES ('$nombre', '$apellidos', '$correo', '$password')");
        
        if ($sql == 1) {
            echo '<div style="color:green;">Usuario registrado correctamente</div>';
        } else {
            echo '<div style="color:red;">Error al registrar</div>';
        }
        
    } else {
        echo '<div style="color:orange;">Por favor, rellena todos los campos</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro Jacefit</title>
</head>
<body>
    <h2>Crear Cuenta</h2>
    <form method="POST" action="">
        Nombre: <input type="text" name="nombre"><br><br>
        Apellidos: <input type="text" name="apellidos"><br><br>
        Correo: <input type="email" name="correo"><br><br>
        Contraseña: <input type="password" name="password"><br><br>
        <input type="submit" value="Registrarme" name="btnregistrar">
    </form>
    <br>
    <a href="login.php">¿Ya tienes cuenta? Logueate aquí</a>
</body>
</html>