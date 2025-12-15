<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$correo = isset($_GET['correo']) ? trim($_GET['correo']) : '';

if ($correo === '') {
    echo json_encode(["existe" => false]);
    exit;
}

$stmt = $conn->prepare("SELECT 1 FROM USUARIOS WHERE CORREO = ? LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$res = $stmt->get_result();

echo json_encode([
    "existe" => $res->num_rows > 0
]);
?>
