<?php
session_start();
require('./conexion.php');

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ./inicioSesion.php");
    exit();
}

$usuario_id = $_SESSION['usuario_id'];

$sql = "SELECT * FROM sesiones WHERE Usuario_id = $usuario_id";
$resultado = $conexion->query($sql);

$sesiones = [];
if ($resultado->num_rows > 0) {
    while ($row = $resultado->fetch_assoc()) {
        $sesiones[] = $row;
    }
}

echo json_encode($sesiones);

$conexion->close();
?>
