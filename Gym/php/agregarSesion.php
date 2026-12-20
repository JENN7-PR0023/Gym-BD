<?php
session_start();
require('./conexion.php');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['ok' => false, 'mensaje' => 'Usuario no autenticado']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$fecha = $data['fecha'];
$hora = $data['hora'];
$instructor = $data['instructor'];
$usuario_id = $_SESSION['usuario_id'];

$sql_insert = "INSERT INTO sesiones (Fecha, Hora, Instructor_nombre, Usuario_id) VALUES ('$fecha', '$hora', '$instructor', $usuario_id)";
if ($conexion->query($sql_insert) === TRUE) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'mensaje' => 'Error al agregar la sesión']);
}

$conexion->close();
?>
