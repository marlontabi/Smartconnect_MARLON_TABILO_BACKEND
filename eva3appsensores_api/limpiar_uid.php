<?php
header('Content-Type: text/plain; charset=utf-8');

$archivo = __DIR__ . '/uid.txt';
file_put_contents($archivo, "");
echo "OK";
?>
