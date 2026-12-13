<?php

declare(strict_types=1);

$texto = 'Desarrollo Web con PHP';

var_dump(str_contains($texto, 'PHP'));
var_dump(strpos($texto, 'PHP'));

$posicion = strpos($texto, 'Desarrollo');

if ($posicion !== false) {
    echo "Encontrado en la posición $posicion" . PHP_EOL;
} else {
    echo 'No encontrado' . PHP_EOL;
}
