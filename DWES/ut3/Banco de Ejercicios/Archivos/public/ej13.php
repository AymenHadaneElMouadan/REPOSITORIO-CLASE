<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

function decidir(mixed $portada): string
{
    if ($portada === null) {
        return 'Sin clave portada: se continúa sin nueva portada.';
    }

    if (!estructuraArchivoValida($portada)) {
        return 'Error: estructura no válida.';
    }

    return match ($portada['error']) {
        UPLOAD_ERR_NO_FILE => 'No se ha seleccionado archivo: se continúa sin nueva portada.',
        UPLOAD_ERR_OK => 'Recibida: se comprueban tamaño y formato.',
        default => 'Error: ' . mensajeErrorSubida($portada['error']),
    };
}

$casos = [
    'clave ausente' => null,
    'UPLOAD_ERR_NO_FILE' => ['error' => UPLOAD_ERR_NO_FILE, 'size' => 0, 'tmp_name' => ''],
    'UPLOAD_ERR_OK' => ['error' => UPLOAD_ERR_OK, 'size' => 1000, 'tmp_name' => '/tmp/php123'],
    'UPLOAD_ERR_INI_SIZE' => ['error' => UPLOAD_ERR_INI_SIZE, 'size' => 0, 'tmp_name' => ''],
    'UPLOAD_ERR_PARTIAL' => ['error' => UPLOAD_ERR_PARTIAL, 'size' => 0, 'tmp_name' => ''],
    'estructura de portada[]' => ['error' => [0], 'size' => [10], 'tmp_name' => ['x']],
];

foreach ($casos as $caso => $portada) {
    echo e($caso) . ': ' . e(decidir($portada)) . '<br>' . PHP_EOL;
}
