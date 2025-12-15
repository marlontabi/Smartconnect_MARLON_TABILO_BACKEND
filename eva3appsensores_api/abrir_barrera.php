<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$stmt = $conn->prepare("UPDATE BARRERA_ESTADO SET ESTADO = 'ABIERTA', ULTIMA_ACTUALIZACION = NOW() WHERE ID = 1");
if ($stmt->execute()) {
    $sqlEv = "INSERT INTO EVENTOS_ACCESO (ID_SENSOR, ID_USUARIO, TIPO_EVENTO, FECHA_HORA, RESULTADO)
              VALUES (NULL, NULL, 'APERTURA_MANUAL_APP', NOW(), 'PERMITIDO')";
    $conn->query($sqlEv);

    echo json_encode([
        "success" => true,
        "message" => "Barrera abierta"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "No se pudo abrir la barrera"
    ]);
}
?>
