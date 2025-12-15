<?php
header('Content-Type: application/json; charset=utf-8');
require_once 'conexion.php';

$res = $conn->query("SELECT ID_DEPARTAMENTO, NUMERO, TORRE, PISO, CONDOMINIO FROM DEPARTAMENTOS ORDER BY TORRE, NUMERO");

$departamentos = [];
while ($row = $res->fetch_assoc()) {
    $nombre = $row['TORRE'] . " " . $row['NUMERO'];
    if ($row['PISO'] !== null && $row['PISO'] !== '') {
        $nombre .= " - Piso " . $row['PISO'];
    }
    if ($row['CONDOMINIO'] !== null && $row['CONDOMINIO'] !== '') {
        $nombre .= " - " . $row['CONDOMINIO'];
    }

    $departamentos[] = [
        "id"     => (int)$row['ID_DEPARTAMENTO'],
        "nombre" => $nombre
    ];
}

echo json_encode([
    "success" => true,
    "departamentos" => $departamentos
]);
?>
