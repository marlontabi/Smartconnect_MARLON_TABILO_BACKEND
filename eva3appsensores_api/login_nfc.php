<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$codigo_sensor = isset($_POST['codigo_sensor']) ? trim($_POST['codigo_sensor']) : '';

if ($codigo_sensor === '') {
    echo json_encode([
        "success" => false,
        "message" => "Código de sensor vacío"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT s.ID_SENSOR,
                               s.CODIGO_SENSOR,
                               s.ESTADO AS ESTADO_SENSOR,
                               s.ID_DEPARTAMENTO AS DEP_SENSOR,
                               u.ID_USUARIO,
                               u.NOMBRE,
                               u.CORREO,
                               u.ESTADO AS ESTADO_USUARIO,
                               u.ROL,
                               u.ID_DEPARTAMENTO
                        FROM SENSORES s
                        LEFT JOIN USUARIOS u ON s.ID_USUARIO = u.ID_USUARIO
                        WHERE s.CODIGO_SENSOR = ?
                        LIMIT 1");
$stmt->bind_param("s", $codigo_sensor);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    $stmtIns = $conn->prepare("INSERT INTO SOLICITUDES_ACCESO (CODIGO_SENSOR, ORIGEN) VALUES (?, 'RFID')");
    $stmtIns->bind_param("s", $codigo_sensor);
    $stmtIns->execute();

    echo json_encode([
        "success" => false,
        "message" => "Sensor no registrado"
    ]);
    exit;
}

$row = $res->fetch_assoc();

$id_sensor     = (int)$row['ID_SENSOR'];
$id_usuario    = $row['ID_USUARIO'] !== null ? (int)$row['ID_USUARIO'] : 0;
$estadoSensor  = $row['ESTADO_SENSOR'];
$estadoUsuario = $row['ESTADO_USUARIO'];
$rol           = $row['ROL'];

if ($id_usuario <= 0 || $estadoUsuario === null) {
    echo json_encode([
        "success" => false,
        "message" => "Sensor sin usuario asignado"
    ]);
    exit;
}

if ($estadoUsuario !== 'ACTIVO' || $estadoSensor !== 'ACTIVO') {
    if ($rol !== 'ADMIN') {
        $stmtSol = $conn->prepare("INSERT INTO SOLICITUDES_ACCESO (ID_SENSOR, ID_USUARIO, CODIGO_SENSOR, ORIGEN) 
                                   VALUES (?, ?, ?, 'RFID')");
        $stmtSol->bind_param("iis", $id_sensor, $id_usuario, $codigo_sensor);
        $stmtSol->execute();
    }

    echo json_encode([
        "success" => false,
        "message" => "Usuario inactivo, bloqueado o sensor no activo"
    ]);
    exit;
}

if ($rol !== 'ADMIN') {
    $stmtEv = $conn->prepare("INSERT INTO EVENTOS_ACCESO (ID_SENSOR, ID_USUARIO, TIPO_EVENTO, FECHA_HORA, RESULTADO)
                              VALUES (?, ?, 'ACCESO_VALIDO', NOW(), 'PERMITIDO')");
    $stmtEv->bind_param("ii", $id_sensor, $id_usuario);
    $stmtEv->execute();
}

$stmtUp = $conn->prepare("UPDATE USUARIOS SET ULTIMO_ACCESO = NOW() WHERE ID_USUARIO = ?");
$stmtUp->bind_param("i", $id_usuario);
$stmtUp->execute();

echo json_encode([
    "success" => true,
    "usuario" => [
        "ID_USUARIO"      => $id_usuario,
        "NOMBRE"          => $row['NOMBRE'],
        "CORREO"          => $row['CORREO'],
        "ID_DEPARTAMENTO" => (int)$row['ID_DEPARTAMENTO'],
        "ROL"             => $rol
    ]
]);
?>
