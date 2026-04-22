<?php
session_start();

// Vaciamos todas las variables de sesión de memoria
$_SESSION = [];

// Destruimos la sesión del servidor
session_destroy();

// Redirigimos al login (está en la raíz, no en /php/)
header("location: ../login.html");
exit();
