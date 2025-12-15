<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$stmt = $conn->prepare("UPDATE BARRERA_ESTADO SET ESTADO = 'CERRADA', ULTIMA_ACTUALIZACION = NOW() WHERE ID = 1");
if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Barrera cerrada"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo cerrar la barrera"
    ]);
}

$stmt->close();
$conn->close();
?>
