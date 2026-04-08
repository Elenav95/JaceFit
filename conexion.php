<?php
// Configuración de la base de datos en XAMPP
$servidor = "localhost";
$usuario  = "root";
$password = "";
$base_datos = "jacefit"; 

// Crear la conexión
$conexion = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Verificar si funciona
if (!$conexion) {
    die("Error al conectar: " . mysqli_connect_error());
}

//esto es para que reconozca la ñ y algun caracter especial
mysqli_set_charset($conexion, "utf8");
?>
