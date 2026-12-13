<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$nombre = $_GET['nombre'] ?? null;

if (!nombrePortadaValido($nombre)) {
    http_response_code(404);
    exit;
}

$ruta = DIRECTORIO_PORTADAS . '/' . $nombre;
$mime = is_file($ruta) ? detectarMime($ruta) : false;

if ($mime === false || !isset(EXTENSIONES_PORTADA[$mime])) {
    http_response_code(404);
    exit;
}

header('Content-Type: ' . $mime);
header('X-Content-Type-Options: nosniff');
readfile($ruta);
