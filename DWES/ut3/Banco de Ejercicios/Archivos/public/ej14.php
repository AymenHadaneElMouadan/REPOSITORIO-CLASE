<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

foreach ([0, 1, 2097152, 2097153] as $tamano) {
    echo $tamano . ': ' . (tamanoValido($tamano) ? 'aceptado' : 'La portada debe ocupar como máximo 2 MiB') . '<br>' . PHP_EOL;
}

echo 'upload_max_filesize: ' . e((string) ini_get('upload_max_filesize')) . '<br>' . PHP_EOL;
echo 'post_max_size: ' . e((string) ini_get('post_max_size')) . '<br>' . PHP_EOL;
echo 'max_file_uploads: ' . e((string) ini_get('max_file_uploads')) . '<br>' . PHP_EOL;
