<?php

declare(strict_types=1);

require_once __DIR__ . '/clases.php';

$recursos = [
    new Libro(10, 'Dune', 412),
    new Revista(20, 'Revista Ciencia', 7),
];

foreach ($recursos as $recurso) {
    echo "{$recurso->id()} | {$recurso->titulo()} | {$recurso->tipo()} | {$recurso->origen()}" . PHP_EOL;
    echo $recurso->ficha() . PHP_EOL;
}
