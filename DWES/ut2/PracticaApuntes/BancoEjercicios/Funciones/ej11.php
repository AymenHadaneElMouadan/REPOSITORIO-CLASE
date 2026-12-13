<?php

declare(strict_types=1);

$generos = ['terror', 'ciencia', 'fantasia'];

$clave = array_search('terror', $generos, true);

if ($clave !== false) {
    echo "Encontrado en la clave $clave" . PHP_EOL;
} else {
    echo 'No encontrado' . PHP_EOL;
}
