<?php

declare(strict_types=1);

final class Libro
{
    public string $titulo;
    public int $paginas = 0;
    public bool $disponible = true;
}

$libro = new Libro();

try {
    echo $libro->titulo . PHP_EOL;
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . PHP_EOL;
}

$libro->titulo = 'Solaris';
$libro->paginas = 216;

echo $libro->titulo . PHP_EOL;
echo $libro->paginas . PHP_EOL;
var_dump($libro->disponible);
