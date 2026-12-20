<?php
session_start();
require('./conexion.php');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$sesion_id = $data['id'];
$nueva_fecha = $data['fecha'];
$nueva_hora = $data['hora'];
$nuevo_instructor = $data['instructor'];

$sql_update = "UPDATE sesiones SET Fecha = '$nueva_fecha', Hora = '$nueva_hora', Instructor_nombre = '$nuevo_instructor' WHERE Id = $sesion_id";
if ($conexion->query($sql_update) === TRUE) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'mensaje' => 'Error al modificar la sesión']);
}

$conexion->close();
?>
