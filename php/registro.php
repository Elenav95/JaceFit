<?php
// este script sirve para registrar nuevos usuarios en la plataforma
// valida los datos del formulario y almacena la información de forma segura en la base de datos

// incluye la conexión a la base de datos pdo
include("conexion.php");

// comprueba que el formulario se envíe mediante el método post
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // verifica que los campos obligatorios no estén vacíos
    if (!empty($_POST["nombre"]) && !empty($_POST["correo"]) && !empty($_POST["password"])) {

        // captura y limpia los datos recibidos eliminando espacios sobrantes
        $nombre    = trim($_POST["nombre"]);
        $apellidos = trim($_POST["apellidos"]);
        $correo    = trim($_POST["correo"]);
        $telefono  = preg_replace('/\s+/', '', trim($_POST["telefono"] ?? "")); //elimina espacios
        $password  = $_POST["password"];
        $password2 = $_POST["confirmPassword"] ?? "";

        // valida que el correo electrónico tenga un formato correcto
        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            header("location: ../signup.html?error=email");
            exit();
        }

        // comprueba que la contraseña y su confirmación sean idénticas
        if ($password !== $password2) {
            header("location: ../signup.html?error=password");
            exit();
        }

        // se verifica que la clave cumpla con los requisitos mínimos de seguridad
        if (
            strlen($password) < 8 ||
            !preg_match('/[A-Z]/', $password) ||
            !preg_match('/[a-z]/', $password) ||
            !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            header("location: ../signup.html?error=short");
            exit();
        }

        // consulta la base de datos para asegurar que el email no esté duplicado
        $check = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $check->execute([$correo]);

        if ($check->fetch()) {
            header("location: ../signup.html?error=existe");
            exit();
        }

        // se genera un hash seguro para almacenar la contraseña
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        // prepara e inserta el nuevo registro en la tabla usuarios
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
            // se envía el correo como parámetro para facilitar el login posterior
            $emailEncoded = urlencode($correo);
            header("location: ../login.html?registro=ok&email=$emailEncoded");
            exit();
        } else {
            // muestra error en caso de fallo en la inserción de datos
            header("location: ../signup.html?error=bd");
            exit();
        }
    } else {
        // gestiona el error cuando faltan campos por rellenar
        header("location: ../signup.html?error=campos");
        exit();
    }
}
