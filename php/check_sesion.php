<?php
//  sirve para comprobar el estado de la sesión del usuario
// devuelve los datos básicos del usuario si está autenticado o un estado falso si no lo está

// inicia el manejo de sesiones para acceder a los datos guardados
session_start();
// establece el tipo de contenido como json para la respuesta
header('Content-Type: application/json');

// verifica si existe un identificador de usuario en la sesión actual
if (isset($_SESSION["id"])) {
    // devuelve un objeto json con el nombre y el rol del usuario autenticado
    echo json_encode([
        "logueado" => true,
        "nombre"   => $_SESSION["nombre"],
        "rol"      => $_SESSION["rol"]
    ]);
} else {
    // retorna el estado de no logueado cuando no se encuentra la sesión
    echo json_encode(["logueado" => false]); // PARA PROBAR EN LOCAL CAMBIAR A  TRUE
}
