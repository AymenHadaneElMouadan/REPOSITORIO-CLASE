<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Model\Libro;
use App\Model\Personas\Autor;
use App\Service\CatalogoService;

$dune = new Libro('Dune', new Autor('Frank Herbert'));
$solaris = new Libro('Solaris', new Autor('Stanislaw Lem'));

$servicio = new CatalogoService([$dune, $solaris]);

foreach ($servicio->fichas() as $ficha) {
    echo $ficha . PHP_EOL;
}

$vacio = new CatalogoService([]);

foreach ($vacio->fichas() as $ficha) {
    echo $ficha . PHP_EOL;
}
