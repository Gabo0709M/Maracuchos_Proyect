<?php
require 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $usuario = trim($_POST['usuario']);
    $correo = trim($_POST['correo']);
    $clave = trim($_POST['clave']);

    $stmt = $conn->prepare("
        SELECT id_usuario
        FROM usuarios
        WHERE nombre_usuario = ?
    ");

    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {

        header("Location: maracuchos-inicio.php?registro=usuarioExiste");
        exit;
    }

    $stmt = $conn->prepare("
        INSERT INTO usuarios
        (correo,nombre_usuario,clave,rol)
        VALUES
        (?, ?, ?, 'cliente')
    ");

    $stmt->bind_param(
        "sss",
        $correo,
        $usuario,
        $clave
    );

    $stmt->execute();

    header("Location: maracuchos-inicio.php?registro=ok");
    exit;
}
?>