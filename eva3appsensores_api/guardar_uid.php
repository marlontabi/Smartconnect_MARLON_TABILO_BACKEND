<?php
header('Content-Type: text/plain; charset=utf-8');

$codigo = '';

if (isset($_POST['codigo_sensor'])) {
    $codigo = trim($_POST['codigo_sensor']);
}

if ($codigo === '') {
    $raw = file_get_contents('php://input');
    if ($raw !== '') {
        parse_str($raw, $parsed);
        if (isset($parsed['codigo_sensor'])) {
            $codigo = trim($parsed['codigo_sensor']);
        }
    }
}

if ($codigo === '') {
    echo "ERROR:VACIO";
    exit;
}

$archivo = __DIR__ . '/uid.txt';

if (!is_writable(__DIR__)) {
    echo "ERROR:DIR";
    exit;
}

if (file_put_contents($archivo, $codigo) !== false) {
    echo "OK";
} else {
    echo "ERROR:WRITE";
}
?>
