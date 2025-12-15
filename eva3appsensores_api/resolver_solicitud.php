<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$id_solicitud = isset($_POST['id_solicitud']) ? (int)$_POST['id_solicitud'] : 0;
$accion       = isset($_POST['accion']) ? trim($_POST['accion']) : '';

if ($id_solicitud <= 0 || ($accion !== 'PERMITIR' && $accion !== 'DENEGAR')) {
    echo json_encode([
        "success" => false,
        "message" => "Datos inválidos"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECT s.ID_SOLICITUD,
                               s.ID_SENSOR,
                               s.ID_USUARIO,
                               s.CODIGO_SENSOR,
                               s.ESTADO,
                               s.ORIGEN,
                               u.ROL
                        FROM SOLICITUDES_ACCESO s
                        LEFT JOIN USUARIOS u ON s.ID_USUARIO = u.ID_USUARIO
                        WHERE s.ID_SOLICITUD = ?");
$stmt->bind_param("i", $id_solicitud);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Solicitud no encontrada"
    ]);
    exit;
}

$row = $res->fetch_assoc();

if ($row['ESTADO'] !== 'PENDIENTE') {
    echo json_encode([
        "success" => false,
        "message" => "La solicitud ya fue resuelta"
    ]);
    exit;
}

$nuevoEstado = $accion === 'PERMITIR' ? 'PERMITIDO' : 'DENEGADO';
$tipoEvento  = $accion === 'PERMITIR' ? 'ACCESO_VALIDO' : 'ACCESO_RECHAZADO';
$resultado   = $accion === 'PERMITIR' ? 'PERMITIDO' : 'DENEGADO';

$conn->begin_transaction();

$stmtUpd = $conn->prepare("UPDATE SOLICITUDES_ACCESO SET ESTADO = ? WHERE ID_SOLICITUD = ?");
$stmtUpd->bind_param("si", $nuevoEstado, $id_solicitud);
$stmtUpd->execute();

$id_sensor  = $row['ID_SENSOR'] !== null ? (int)$row['ID_SENSOR'] : null;
$id_usuario = $row['ID_USUARIO'] !== null ? (int)$row['ID_USUARIO'] : null;

if ($row['ROL'] === null || $row['ROL'] !== 'ADMIN') {
    $sqlEv = "INSERT INTO EVENTOS_ACCESO (ID_SENSOR, ID_USUARIO, TIPO_EVENTO, FECHA_HORA, RESULTADO) 
              VALUES (?, ?, ?, NOW(), ?)";
    $stmtEv = $conn->prepare($sqlEv);
    $stmtEv->bind_param(
        "iiss",
        $id_sensor,
        $id_usuario,
        $tipoEvento,
        $resultado
    );
    $stmtEv->execute();
}

if ($accion === 'PERMITIR') {
    $stmtBarr = $conn->prepare("UPDATE BARRERA_ESTADO SET ESTADO = 'ABIERTA', ULTIMA_ACTUALIZACION = NOW() WHERE ID = 1");
    $stmtBarr->execute();
}

$conn->commit();

echo json_encode([
    "success" => true,
    "message" => "Solicitud actualizada"
]);
?>
