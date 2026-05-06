<?php

include("conexion.php");


// comprobar que el formulario fue enviado por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!empty($_POST["nombre"]) && !empty($_POST["correo"]) && !empty($_POST["password"])) {

        $nombre    = trim($_POST["nombre"]);
        $apellidos = trim($_POST["apellidos"]);
        $correo    = trim($_POST["correo"]);
        $telefono  = preg_replace('/\s+/', '', trim($_POST["telefono"] ?? "")); //elimina espacios
        $password  = $_POST["password"];
        $password2 = $_POST["confirmPassword"] ?? "";


        // validaciones
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            header("location: ../signup.html?error=email");
            exit();
        }

        if ($password !== $password2) {
            header("location: ../signup.html?error=password");
            exit();
        }

        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            header("location: ../signup.html?error=short");
            exit();
        }

        // verificando que el email no esté registrado
        $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$correo]);

        if ($check->fetch()) {
            header("location: ../signup.html?error=existe");
            exit();
        }

        // encriptamos contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // insertamos en la BD
        $stmt = $conexion->prepare("
            INSERT INTO usuarios (nombre, apellidos, email, telefono, password) 
            VALUES (?, ?, ?, ?, ?)
        ");

        $resultado = $stmt->execute([
            $nombre,
            $apellidos,
            $correo,
            $telefono,
            $passwordHash
        ]);

        if ($resultado) {
            // se pasa  el email como parámetro en la URL, para que aparezca en el campo login tras registro
            $emailEncoded = urlencode($correo);
            header("location: ../login.html?registro=ok&email=$emailEncoded");
            exit();
        } else {
            header("location: ../signup.html?error=bd");
            exit();
        }
    } else {
        header("location: ../signup.html?error=campos");
        exit();
    }
}
