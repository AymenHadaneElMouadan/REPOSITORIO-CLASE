<?php

declare(strict_types=1);

$libros = [
    'a' => ['titulo' => 'It', 'paginas' => 1504],
    'b' => ['titulo' => 'Dune', 'paginas' => 412],
    'c' => ['titulo' => '1984', 'paginas' => 328],
];

usort($libros, fn (array $a, array $b): int => $a['paginas'] <=> $b['paginas']);
print_r($libros);

usort($libros, fn (array $a, array $b): int => $b['paginas'] <=> $a['paginas']);
print_r($libros);

echo 'usort renumera las claves desde 0.' . PHP_EOL;
