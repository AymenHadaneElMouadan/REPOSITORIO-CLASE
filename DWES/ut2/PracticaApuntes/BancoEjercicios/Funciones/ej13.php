<?php

declare(strict_types=1);

$generos = ['terror', 'ciencia', 'terror', 'fantasia', 'ciencia'];
print_r(array_unique($generos));

$claves = ['titulo', 'autor', 'paginas'];
$valores = ['Dune', 'Frank Herbert', 412];
print_r(array_combine($claves, $valores));

echo 'Ambos arrays deben tener el mismo número de elementos.' . PHP_EOL;
