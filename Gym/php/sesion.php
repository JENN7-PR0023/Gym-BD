<?php
session_start();
require('./conexion.php');

$json = array();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conexion->real_escape_string($_POST["Email"]);
    $contrasena = $conexion->real_escape_string($_POST["Contraseña"]);

    $sql = "SELECT * FROM usuarios WHERE Email = '$email'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();

        if ($contrasena === $usuario['Contraseña']) {
            $_SESSION['usuario_id'] = $usuario['Id'];
            $_SESSION['usuario_nombre'] = $usuario['Nombre'];
            
            $json[] = array(
                'clave' => 'ok',
                'nombre' => 'Inicio de sesión exitoso'
            );
        } else {
            $json[] = array(
                'clave' => 'error',
                'nombre' => 'Contraseña incorrecta'
            );
        }
    } else {
        $json[] = array(
            'clave' => 'error',
            'nombre' => 'El correo electrónico no está registrado'
        );
    }

    $conexion->close();
    echo json_encode($json);
}
?>
