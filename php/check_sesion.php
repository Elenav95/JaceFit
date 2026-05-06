<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION["id"])) {
    echo json_encode([
        "logueado" => true,
        "nombre"   => $_SESSION["nombre"],
        "rol"      => $_SESSION["rol"]
    ]);
} else {
    echo json_encode(["logueado" => false]); // para probar en local cambiar a true
}
?>
