<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

try {
    $nombre = generarNombre('png');
    $destino = prepararDestino($nombre);

    echo 'Nombre: ' . e($nombre) . '<br>' . PHP_EOL;
    echo '32 hexadecimales: ' . (preg_match('/\A[a-f0-9]{32}\.png\z/', $nombre) === 1 ? 'sí' : 'no') . '<br>' . PHP_EOL;
    echo 'Destino preparado en storage/portadas<br>' . PHP_EOL;
} catch (Random\RandomException) {
    echo 'No se pudo generar el nombre.<br>' . PHP_EOL;
} catch (RuntimeException $e) {
    echo e($e->getMessage()) . '<br>' . PHP_EOL;
}
