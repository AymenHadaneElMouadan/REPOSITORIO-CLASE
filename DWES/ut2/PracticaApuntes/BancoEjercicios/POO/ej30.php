<?php

declare(strict_types=1);

final class Libro
{
    public function __construct(
        public string $titulo,
        public bool $disponible = true,
    ) {}
}

$dune = new Libro('Dune');
$solaris = new Libro('Solaris', false);

var_dump($dune);
var_dump($solaris);

try {
    $vacio = new Libro();
} catch (ArgumentCountError $e) {
    echo 'ArgumentCountError: ' . $e->getMessage() . PHP_EOL;
}
