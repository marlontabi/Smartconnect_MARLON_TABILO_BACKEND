<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$nombre   = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
$correo   = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$rut      = isset($_POST['rut']) ? trim($_POST['rut']) : '';
$telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
$clave    = isset($_POST['clave']) ? $_POST['clave'] : '';

if ($nombre === '' || $correo === '' || $rut === '' || $telefono === '' || $clave === '') {
    echo json_encode([
        "success" => false,
        "message" => "Faltan datos obligatorios."
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT ID_USUARIO FROM USUARIOS WHERE CORREO = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "El correo ya está registrado."
    ]);
    exit;
}
$stmt->close();

$hash = password_hash($clave, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO USUARIOS (NOMBRE, CORREO, CLAVE, ID_DEPARTAMENTO, ESTADO, ROL, TELEFONO, RUT)
    VALUES (?, ?, ?, NULL, 'ACTIVO', 'OPERADOR', ?, ?)
");
$stmt->bind_param("sssss", $nombre, $correo, $hash, $telefono, $rut);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Usuario registrado correctamente."
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar el usuario."
    ]);
}

$stmt->close();
$conn->close();
?>
