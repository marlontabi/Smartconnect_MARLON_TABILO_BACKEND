<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$res = $conn->query("SELECT ESTADO, ULTIMA_ACTUALIZACION FROM BARRERA_ESTADO WHERE ID = 1 LIMIT 1");
if ($res->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Sin registro de barrera"
    ]);
    exit;
}

$row = $res->fetch_assoc();

echo json_encode([
    "success"            => true,
    "estado"             => $row['ESTADO'],
    "ultima_actualizacion" => $row['ULTIMA_ACTUALIZACION']
]);
?>
