
<?php
session_start();

// Si tiene sesión redirige a panel de usuario
if (isset($_SESSION["id"])) {
    header("location: ../perfil.html");
} else {
    // Si no tiene sesión redirige a login
    header("location: ../login.html");
}
exit();
?>