<?php
require_once 'conexion.php';

$id_sensor = isset($_POST['id_sensor']) ? (int)$_POST['id_sensor'] : 0;
$estado    = isset($_POST['estado']) ? trim($_POST['estado']) : '';

if ($id_sensor <= 0 || $estado === '') {
    echo "ERROR";
    exit;
}

$estadoUpper = mb_strtoupper($estado, 'UTF-8');
if (!in_array($estadoUpper, ['ACTIVO','INACTIVO','PERDIDO','BLOQUEADO'], true)) {
    echo "ERROR";
    exit;
}

$stmt = $conn->prepare("UPDATE SENSORES SET ESTADO = ? WHERE ID_SENSOR = ?");
$stmt->bind_param("si", $estadoUpper, $id_sensor);
if ($stmt->execute()) {
    echo "OK";
} else {
    echo "ERROR";
}
?>

