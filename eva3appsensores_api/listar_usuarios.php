<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$id_departamento = isset($_GET['id_departamento']) ? (int)$_GET['id_departamento'] : 0;

if ($id_departamento > 0) {
    $stmt = $conn->prepare("
        SELECT ID_USUARIO, NOMBRE
        FROM USUARIOS
        WHERE ID_DEPARTAMENTO = ? OR ID_DEPARTAMENTO IS NULL
    ");
    $stmt->bind_param("i", $id_departamento);
} else {
    $stmt = $conn->prepare("
        SELECT ID_USUARIO, NOMBRE
        FROM USUARIOS
    ");
}

$stmt->execute();
$res = $stmt->get_result();

$usuarios = [];

while ($row = $res->fetch_assoc()) {
    $usuarios[] = [
        "id_usuario" => (int)$row['ID_USUARIO'],
        "NOMBRE" => $row['NOMBRE']
    ];
}

echo json_encode([
    "success"  => true,
    "usuarios" => $usuarios
]);

$stmt->close();
$conn->close();
?>
