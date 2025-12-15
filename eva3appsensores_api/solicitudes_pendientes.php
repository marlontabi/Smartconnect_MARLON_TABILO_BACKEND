<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$idDepto = isset($_GET['id_departamento']) ? (int)$_GET['id_departamento'] : 0;

$sql = "SELECT s.ID_SOLICITUD,
               s.CODIGO_SENSOR,
               s.FECHA_HORA,
               s.ESTADO,
               s.ORIGEN,
               s.ID_USUARIO,
               s.ID_SENSOR,
               u.NOMBRE AS NOMBRE_USUARIO,
               u.ROL AS ROL_USUARIO,
               u.ID_DEPARTAMENTO AS DEP_USUARIO,
               se.ID_DEPARTAMENTO AS DEP_SENSOR
        FROM SOLICITUDES_ACCESO s
        LEFT JOIN USUARIOS u ON s.ID_USUARIO = u.ID_USUARIO
        LEFT JOIN SENSORES se ON s.ID_SENSOR = se.ID_SENSOR
        WHERE s.ESTADO = 'PENDIENTE'
          AND (u.ROL IS NULL OR u.ROL <> 'ADMIN')";

$params = [];
$types  = "";

if ($idDepto > 0) {
    $sql .= " AND (u.ID_DEPARTAMENTO = ? OR se.ID_DEPARTAMENTO = ?)";
    $types .= "ii";
    $params[] = $idDepto;
    $params[] = $idDepto;
}

$sql .= " ORDER BY s.FECHA_HORA DESC";

if ($types !== "") {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

$solicitudes = [];
while ($row = $res->fetch_assoc()) {
    $solicitudes[] = [
        "id_solicitud"   => (int)$row['ID_SOLICITUD'],
        "codigo_sensor"  => $row['CODIGO_SENSOR'],
        "fecha_hora"     => $row['FECHA_HORA'],
        "estado"         => $row['ESTADO'],
        "origen"         => $row['ORIGEN'],
        "nombre_usuario" => $row['NOMBRE_USUARIO'] !== null ? $row['NOMBRE_USUARIO'] : "Sin usuario"
    ];
}

if (count($solicitudes) === 0) {
    echo json_encode([
        "success" => false,
        "message" => "No hay solicitudes pendientes",
        "solicitudes" => []
    ]);
} else {
    echo json_encode([
        "success" => true,
        "solicitudes" => $solicitudes
    ]);
}
?>
