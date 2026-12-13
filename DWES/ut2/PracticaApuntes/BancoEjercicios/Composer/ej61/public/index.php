<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\Exception\LibroNoDisponibleException;
use App\Model\Libro;
use App\Repository\ArrayLibroRepository;
use App\Service\CatalogoService;

function mostrar(string $cabecera, array $libros): void
{
    echo "--- $cabecera" . PHP_EOL;

    if ($libros === []) {
        echo 'Sin resultados' . PHP_EOL;
    }

    foreach ($libros as $libro) {
        echo "{$libro->titulo()} ({$libro->paginas()} páginas)" . PHP_EOL;
    }
}

$servicio = new CatalogoService(new ArrayLibroRepository([
    new Libro(10, 'Dune', 412),
    new Libro(20, 'Solaris', 216, false),
    new Libro(30, 'Drácula', 418),
    new Libro(40, 'El Hobbit', 310),
]));

mostrar('Todos hasta 500', $servicio->buscarDisponibles('', 500));
mostrar('"  DRÁ  " hasta 500', $servicio->buscarDisponibles('  DRÁ  ', 500));
mostrar('"xyz" hasta 500', $servicio->buscarDisponibles('xyz', 500));

$servicio->prestarPorId(10);
echo 'Préstamo del id 10 realizado' . PHP_EOL;

try {
    $servicio->prestarPorId(10);
} catch (LibroNoDisponibleException $e) {
    echo $e->getMessage() . PHP_EOL;
}

mostrar('Tras prestar el id 10', $servicio->buscarDisponibles('', 500));

$servicio->devolverPorId(10);
mostrar('Tras devolver el id 10', $servicio->buscarDisponibles('', 500));

try {
    $servicio->prestarPorId(99);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

try {
    $servicio->buscarDisponibles('', 0);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}
