<?php
session_start();
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['usuario']);
    $clave = trim($_POST['clave']);

    $stmt = $conn->prepare("
        SELECT id_usuario,
               nombre_usuario,
               clave,
               rol
        FROM usuarios
        WHERE nombre_usuario = ?
    ");

    $stmt->bind_param("s", $usuario);
    $stmt->execute();

    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        $datos = $resultado->fetch_assoc();

        /*
         * TEMPORAL
         * Como tus claves están guardadas en texto plano
         */

        if ($clave === $datos['clave']) {

            $_SESSION['id_usuario'] = $datos['id_usuario'];
            $_SESSION['usuario'] = $datos['nombre_usuario'];
            $_SESSION['rol'] = $datos['rol'];

            header("Location: maracuchos-inicio.php");
            exit;
        }
    }

    $_SESSION['error_login'] = "Usuario o contraseña incorrectos";
    header("Location: maracuchos-inicio.php");
    exit;
}
?>