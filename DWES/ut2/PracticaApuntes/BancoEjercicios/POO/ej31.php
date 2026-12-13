<?php

declare(strict_types=1);

final class Libro
{
    public function __construct(
        public string $titulo,
        public bool $disponible = true,
    ) {}

    public function prestar(): void
    {
        $this->disponible = false;
    }

    public function devolver(): void
    {
        $this->disponible = true;
    }
}

$dune = new Libro('Dune');
$solaris = new Libro('Solaris');

$dune->prestar();
var_dump($dune->disponible, $solaris->disponible);

$dune->devolver();
var_dump($dune->disponible, $solaris->disponible);
