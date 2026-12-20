<?php
session_start();
require('./conexion.php');

$json = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conexion->real_escape_string($_POST["Nombre"]);
    $email = $conexion->real_escape_string($_POST["Email"]);
    $contrasena = $conexion->real_escape_string($_POST["Contrasena"]);
    $plan = $conexion->real_escape_string($_POST["Plan"]);


    $sql_email = "SELECT * FROM usuarios WHERE Email = '$email'";
    $resultado_email = $conexion->query($sql_email);

    if ($resultado_email->num_rows > 0) {
        $json[] = array(
            'clave' => 'error',
            'nombre' => 'El correo electrónico ya está registrado.'
        );
    } else {
        $sql = "INSERT INTO usuarios (Nombre, Email, Contraseña, Plan) 
                VALUES ('$nombre', '$email', '$contrasena', '$plan')";

        if ($conexion->query($sql) === TRUE) {
            $json[] = array(
                'clave' => 'ok',
                'nombre' => 'Usuario registrado correctamente.'
            );
        } else {
            $json[] = array(
                'clave' => 'error',
                'nombre' => 'Error al registrar el usuario: ' . $conexion->error
            );
        }
    }

    $conexion->close();
    echo json_encode($json);
}
?>
