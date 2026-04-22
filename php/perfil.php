
<?php
session_start();

// Si tiene sesión → panel de usuario
if (isset($_SESSION["id"])) {
    header("location: ../perfil.html"); // o perfil.php
} else {
    // Si no tiene sesión → login
    header("location: ../login.html");
}
exit();
?>