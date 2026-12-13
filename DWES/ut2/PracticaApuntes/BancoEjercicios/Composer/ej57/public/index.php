<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Exception\LibroNoDisponibleException;
use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Service\CatalogoService;

$libros = [
    new Libro(10, 'Dune', true),
    new Libro(20, 'Solaris', false),
    new Libro(30, 'Drácula', true),
];

$servicio = new CatalogoService(new ArrayLibroRepository($libros));

echo 'Disponibles: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;

$servicio->prestarPorId(10);

echo 'Disponibles: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;
var_dump($libros[0]->estaDisponible());

try {
    $servicio->prestarPorId(10);
} catch (LibroNoDisponibleException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $servicio->prestarPorId(99);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo 'Disponibles: ' . implode(', ', $servicio->titulosDisponibles()) . PHP_EOL;
