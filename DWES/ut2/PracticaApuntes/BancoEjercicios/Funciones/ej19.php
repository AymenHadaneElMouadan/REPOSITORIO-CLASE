<?php

declare(strict_types=1);

$patron = '/^LIB-\d{4}-\d{4}$/';
$codigos = ['LIB-2026-0042', 'LIB-26-0042', 'lib-2026-0042'];

foreach ($codigos as $codigo) {
    $resultado = preg_match($patron, $codigo);

    if ($resultado === 1) {
        echo "$codigo: válido" . PHP_EOL;
    } elseif ($resultado === 0) {
        echo "$codigo: inválido" . PHP_EOL;
    } else {
        echo "$codigo: error en el patrón" . PHP_EOL;
    }
}
