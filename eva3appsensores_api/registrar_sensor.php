<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

$codigo_sensor   = isset($_POST['codigo_sensor']) ? trim($_POST['codigo_sensor']) : '';
$tipo            = isset($_POST['tipo']) ? trim($_POST['tipo']) : '';
$id_usuario      = isset($_POST['id_usuario']) ? intval($_POST['id_usuario']) : 0;
$id_departamento = isset($_POST['id_departamento']) ? intval($_POST['id_departamento']) : 0;
$estado          = isset($_POST['estado']) ? trim($_POST['estado']) : 'ACTIVO';

if ($codigo_sensor === '' || $tipo === '' || $id_usuario <= 0 || $id_departamento <= 0) {
    echo json_encode([
        "success" => false,
        "message" => "Datos incompletos para registrar el sensor."
    ]);
    exit;
}

$codigo_sensor = strtoupper($codigo_sensor);

if (!preg_match('/^0X[0-9A-F]{2}( 0X[0-9A-F]{2}){3}$/', $codigo_sensor)) {
    echo json_encode([
        "success" => false,
        "message" => "Código de sensor inválido. Formato esperado: 0XAA 0XBB 0XCC 0XDD."
    ]);
    exit;
}

$tipoUpper = strtoupper($tipo);
if ($tipoUpper === 'TARJETA') {
    $tipoDb = 'TARJETA';
} elseif ($tipoUpper === 'LLAVERO') {
    $tipoDb = 'LLAVERO';
} else {
    echo json_encode([
        "success" => false,
        "message" => "Tipo de sensor inválido."
    ]);
    exit;
}

$estadoUpper = strtoupper($estado);
$validEstados = ['ACTIVO', 'INACTIVO', 'PERDIDO', 'BLOQUEADO'];
if (!in_array($estadoUpper, $validEstados, true)) {
    $estadoUpper = 'ACTIVO';
}

$stmt = $conn->prepare("SELECT ID_SENSOR FROM SENSORES WHERE CODIGO_SENSOR = ?");
$stmt->bind_param("s", $codigo_sensor);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt->close();
    echo json_encode([
        "success" => false,
        "message" => "El código de sensor ya está registrado."
    ]);
    exit;
}
$stmt->close();

$conn->begin_transaction();

$stmt = $conn->prepare("INSERT INTO SENSORES (CODIGO_SENSOR, ESTADO, ID_DEPARTAMENTO, ID_USUARIO, TIPO, FECHA_ALTA) VALUES (?, ?, ?, ?, ?, NOW())");
$stmt->bind_param("ssiss", $codigo_sensor, $estadoUpper, $id_departamento, $id_usuario, $tipoDb);

if (!$stmt->execute()) {
    $conn->rollback();
    echo json_encode([
        "success" => false,
        "message" => "Error al registrar el sensor."
    ]);
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

$stmtUser = $conn->prepare("UPDATE USUARIOS SET ID_DEPARTAMENTO = ? WHERE ID_USUARIO = ?");
$stmtUser->bind_param("ii", $id_departamento, $id_usuario);
$stmtUser->execute();
$stmtUser->close();

$conn->commit();

echo json_encode([
    "success" => true,
    "message" => "Sensor registrado correctamente."
]);

$conn->close();
?>
