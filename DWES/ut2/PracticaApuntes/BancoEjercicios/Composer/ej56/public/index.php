<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Service\CatalogoService;

function mostrar(array $titulos): void
{
    if ($titulos === []) {
        echo 'Sin libros disponibles' . PHP_EOL;
    }

    foreach ($titulos as $titulo) {
        echo $titulo . PHP_EOL;
    }
}

$libros = [
    new Libro(10, 'Dune', true),
    new Libro(20, 'Solaris', false),
    new Libro(30, 'Drácula', true),
];

$servicio = new CatalogoService(new ArrayLibroRepository($libros));
mostrar($servicio->titulosDisponibles());

$vacio = new CatalogoService(new ArrayLibroRepository([]));
mostrar($vacio->titulosDisponibles());
