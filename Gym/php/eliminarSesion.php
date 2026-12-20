<?php
session_start();
require('./conexion.php');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado']);
    exit();
}

$data = json_decode(file_get_contents("php://input"), true);
$sesion_id = $data['id'];

$sql = "DELETE FROM sesiones WHERE Id = $sesion_id";
if ($conexion->query($sql) === TRUE) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'mensaje' => 'Error al eliminar la sesión']);
}

$conexion->close();
?>
