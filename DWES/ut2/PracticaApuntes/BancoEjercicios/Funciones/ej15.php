<?php

declare(strict_types=1);

$catalogo = [
    10 => ['titulo' => 'Solaris'],
    20 => ['titulo' => 'Dune'],
    30 => ['titulo' => 'It'],
];

uasort($catalogo, fn (array $a, array $b): int => strcmp($a['titulo'], $b['titulo']));
print_r($catalogo);

echo 'uasort conserva las claves 10, 20 y 30; usort las sustituiría por 0, 1 y 2.' . PHP_EOL;
