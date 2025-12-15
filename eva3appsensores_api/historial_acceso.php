<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$idDepto = isset($_GET['id_departamento']) ? (int)$_GET['id_departamento'] : 0;

$sql = "SELECT e.ID_EVENTO,
               e.FECHA_HORA,
               e.TIPO_EVENTO,
               e.RESULTADO,
               s.CODIGO_SENSOR,
               u.ROL,
               u.ID_DEPARTAMENTO AS DEP_USUARIO,
               s.ID_DEPARTAMENTO AS DEP_SENSOR
        FROM EVENTOS_ACCESO e
        LEFT JOIN SENSORES s ON e.ID_SENSOR = s.ID_SENSOR
        LEFT JOIN USUARIOS u ON e.ID_USUARIO = u.ID_USUARIO
        WHERE (u.ROL IS NULL OR u.ROL <> 'ADMIN')";

$params = [];
$types  = "";

if ($idDepto > 0) {
    $sql .= " AND (u.ID_DEPARTAMENTO = ? OR s.ID_DEPARTAMENTO = ?)";
    $types .= "ii";
    $params[] = $idDepto;
    $params[] = $idDepto;
}

$sql .= " ORDER BY e.FECHA_HORA DESC";

if ($types !== "") {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

$eventos = [];
while ($e = $res->fetch_assoc()) {
    $eventos[] = [
        "CODIGO_SENSOR" => $e['CODIGO_SENSOR'] !== null ? $e['CODIGO_SENSOR'] : "",
        "TIPO_EVENTO"   => $e['TIPO_EVENTO'],
        "FECHA_HORA"    => $e['FECHA_HORA'],
        "RESULTADO"     => $e['RESULTADO']
    ];
}

if (count($eventos) === 0) {
    echo json_encode([
        "success" => false,
        "message" => "No hay historial disponible",
        "eventos" => []
    ]);
} else {
    echo json_encode([
        "success" => true,
        "eventos" => $eventos
    ]);
}
?>
