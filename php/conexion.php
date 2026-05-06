<?php
$servidor   = "localhost";
$usuario    = "uqepgqcz_jacefit";
$password   = "pryNSHBDyvDEcm5bazUC";
$base_datos = "uqepgqcz_jacefit";
$charset    = "utf8mb4"; // Codificación: soporta tildes, eñes y emojis


// opciones de seguridad, de como queremos que se comporte la conexión

$opciones = [
    // Si ocurre un error en la BD, PHP lanza una excepción con el detalle exacto
    // Sin esto, los errores fallarían en silencio y no sabrías qué pasó
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

    // loa datos de la BD se reciben como array asociativo
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,


    // Esto hace que la protección contra SQL Injection sea REAL y no simulada
    PDO::ATTR_EMULATE_PREPARES => false,
];

// DSN = Data Source Name, es la "dirección" completa de la BD
$dsn = "mysql:host=$servidor;dbname=$base_datos;charset=$charset";


// "try" intenta conectar. Si algo falla, salta al "catch"
try {
    // el objeto PDO que usaremos en todo el proyecto
    $conexion = new PDO($dsn, $usuario, $password, $opciones);
} catch (\PDOException $e) {
    // Si la conexión falla (contraseña incorrecta, BD no existe, servidor caído...)
    die("Error crítico de conexión: " . $e->getMessage());
}
?>
