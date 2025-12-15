<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$idUsuario = isset($_GET['usuario']) ? (int)$_GET['usuario'] : 0;
$idDepto   = isset($_GET['depto']) ? (int)$_GET['depto'] : 0;

$sql = "SELECT s.ID_SENSOR,
               s.CODIGO_SENSOR,
               s.TIPO,
               s.ESTADO,
               u.NOMBRE AS NOMBRE_USUARIO,
               d.TORRE,
               d.NUMERO
        FROM SENSORES s
        LEFT JOIN USUARIOS u ON s.ID_USUARIO = u.ID_USUARIO
        LEFT JOIN DEPARTAMENTOS d ON s.ID_DEPARTAMENTO = d.ID_DEPARTAMENTO
        WHERE 1=1";

$params = [];
$types  = "";

if ($idUsuario > 0) {
    $sql .= " AND s.ID_USUARIO = ?";
    $types .= "i";
    $params[] = $idUsuario;
}

if ($idDepto > 0) {
    $sql .= " AND s.ID_DEPARTAMENTO = ?";
    $types .= "i";
    $params[] = $idDepto;
}

$sql .= " ORDER BY s.ID_SENSOR DESC";

if ($types !== "") {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $res = $stmt->get_result();
} else {
    $res = $conn->query($sql);
}

$sensores = [];
while ($s = $res->fetch_assoc()) {
    $departamento = "";
    if ($s['TORRE'] !== null && $s['TORRE'] !== '') {
        $departamento .= $s['TORRE'];
    }
    if ($s['NUMERO'] !== null && $s['NUMERO'] !== '') {
        $departamento .= " " . $s['NUMERO'];
    }

    $sensores[] = [
        "id_sensor"   => (int)$s['ID_SENSOR'],
        "codigo"      => $s['CODIGO_SENSOR'],
        "tipo"        => $s['TIPO'],
        "estado"      => $s['ESTADO'],
        "usuario"     => $s['NOMBRE_USUARIO'] !== null ? $s['NOMBRE_USUARIO'] : "",
        "departamento"=> $departamento
    ];
}

echo json_encode([
    "success"  => true,
    "sensores" => $sensores
]);
?>
