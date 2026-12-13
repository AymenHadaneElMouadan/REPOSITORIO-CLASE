<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

$libro = array_find($libros, fn (array $l): bool => $l['id'] === 3);
echo $libro !== null ? $libro['titulo'] : 'No encontrado';
echo PHP_EOL;

$libro = array_find($libros, fn (array $l): bool => $l['id'] === 99);
echo $libro !== null ? $libro['titulo'] : 'No encontrado';
echo PHP_EOL;

echo 'array_find devuelve el primer elemento o null; array_filter devuelve un array con todos los que cumplen.' . PHP_EOL;
