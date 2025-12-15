<?php
header('Content-Type: text/plain; charset=utf-8');

$archivo = __DIR__ . '/uid.txt';

if (!file_exists($archivo)) {
    echo "";
    exit;
}

echo trim(file_get_contents($archivo));
?>
