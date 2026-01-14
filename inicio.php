<?php
session_start();

$usuario_correcto = "GABRIEL";
$password_correcto = "12345";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_ingresado = $_POST['usuario'];
    $password_ingresado = $_POST['password'];

    // Validamos el usuario (en mayúsculas) y la contraseña
    if (strtoupper($usuario_ingresado) === $usuario_correcto && $password_ingresado === $password_correcto) {
        $_SESSION['usuario'] = $usuario_correcto;
        
        // CAMBIO AQUÍ: Redirección a index.html
        header("Location: index.html");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos.";
    }
}
?>