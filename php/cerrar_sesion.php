<?php
ini_set('session.cookie_secure', 1);
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_samesite', 'Lax');
session_start();

// Vaciamos todas las variables de sesión de memoria
$_SESSION = [];

// Destruimos la sesión del servidor
session_destroy();

// Redirigimos al login
header("location: ../login.html");
exit();
?>
