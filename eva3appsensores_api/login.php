<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$correo = isset($_POST['correo']) ? trim($_POST['correo']) : '';
$clave  = isset($_POST['clave']) ? trim($_POST['clave']) : '';

if ($correo === '' || $clave === '') {
    echo json_encode([
        "success" => false,
        "message" => "Correo y clave son obligatorios"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT ID_USUARIO, NOMBRE, CORREO, CLAVE, ID_DEPARTAMENTO, ESTADO, ROL 
                        FROM USUARIOS 
                        WHERE CORREO = ? 
                        LIMIT 1");
$stmt->bind_param("s", $correo);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Correo o contraseña incorrectos"
    ]);
    exit;
}

$u = $res->fetch_assoc();

if ($u['CLAVE'] !== $clave) {
    echo json_encode([
        "success" => false,
        "message" => "Correo o contraseña incorrectos"
    ]);
    exit;
}

if ($u['ESTADO'] !== 'ACTIVO') {
    if ($u['ROL'] !== 'ADMIN') {
        $stmtIns = $conn->prepare("INSERT INTO SOLICITUDES_ACCESO (ID_USUARIO, CODIGO_SENSOR, ORIGEN) 
                                   VALUES (?, '', 'APP')");
        $stmtIns->bind_param("i", $u['ID_USUARIO']);
        $stmtIns->execute();
    }

    echo json_encode([
        "success" => false,
        "message" => "Usuario inactivo o bloqueado"
    ]);
    exit;
}

$stmtUp = $conn->prepare("UPDATE USUARIOS SET ULTIMO_ACCESO = NOW() WHERE ID_USUARIO = ?");
$stmtUp->bind_param("i", $u['ID_USUARIO']);
$stmtUp->execute();

echo json_encode([
    "success" => true,
    "usuario" => [
        "ID_USUARIO"     => (int)$u['ID_USUARIO'],
        "NOMBRE"         => $u['NOMBRE'],
        "CORREO"         => $u['CORREO'],
        "ID_DEPARTAMENTO"=> (int)$u['ID_DEPARTAMENTO'],
        "ROL"            => $u['ROL']
    ]
]);
?>
