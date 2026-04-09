<?php
session_start();
if (empty($_SESSION["id"])) {
    header("location: login.php");
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Panel de Control</title>
</head>

<body>
    <h1>Bienvenido/a, <?php echo $_SESSION["nombre"]; ?></h1>
    <p>Has entrado correctamente a Jacefit.</p>
    <br>
    <a href="php/cerrar_sesion.php">Cerrar Sesión</a>
</body>

</html>