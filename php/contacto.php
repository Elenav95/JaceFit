<?php

// Comprobamos que el formulario fue enviado por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre = trim($_POST["nombre"] ?? "");
    $email  = trim($_POST["email"] ?? "");
    $asunto = trim($_POST["asunto"] ?? "");
    $mensaje = trim($_POST["mensaje"] ?? "");

    // Validaciones
    if (empty($nombre) || empty($email) || empty($asunto) || empty($mensaje)) {
        header("location: ../contacto.html?error=campos");
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("location: ../contacto.html?error=email");
        exit();
    }

  //aqui simulo el envio
    header("location: ../contacto.html?enviado=ok");
    exit();
}
?>
