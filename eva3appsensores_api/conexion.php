<?php
$host = "localhost";
$user = "root";
$pass = "Admin123";
$db   = "CONDOMINIO";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "success" => false,
        "message" => "Error de conexión a la base de datos"
    ]);
    exit;
}

/* Zona horaria para PHP (fechas que generes con date(), etc.) */
date_default_timezone_set('America/Santiago');

/* Zona horaria para MySQL (usada en NOW(), CURRENT_TIMESTAMP, etc.) */
/* Usamos offset directo para evitar el problema de 'America/Santiago' */
$conn->query("SET time_zone = '-03:00'");

$conn->set_charset("utf8mb4");
?>
