<?php
$host = "localhost";
$usuario_db = "root";
$clave_db = "";
$nombre_db = "gym";

$conexion = new mysqli($host, $usuario_db, $clave_db, $nombre_db);

if ($conexion->connect_error) {
    die("Conexión fallida: " . $conexion->connect_error);
}
?>
