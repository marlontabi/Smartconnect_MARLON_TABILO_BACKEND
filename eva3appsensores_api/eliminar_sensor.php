<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$id_sensor = isset($_POST['id_sensor']) ? (int)$_POST['id_sensor'] : 0;

if ($id_sensor <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "ID de sensor inválido"
    ]);
    exit;
}

$stmt = $conn->prepare("DELETE FROM SENSORES WHERE ID_SENSOR = ?");
$stmt->bind_param("i", $id_sensor);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo json_encode([
        "success" => true,
        "message" => "Sensor eliminado"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No se encontró el sensor"
    ]);
}

$stmt->close();
$conn->close();
?>
