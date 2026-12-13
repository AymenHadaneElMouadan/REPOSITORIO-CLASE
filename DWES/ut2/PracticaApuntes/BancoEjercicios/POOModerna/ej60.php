<?php

declare(strict_types=1);

$datos = [
    ['titulo' => 'Dune', 'paginas' => 412, 'disponible' => true],
    ['titulo' => 'Solaris', 'paginas' => 216, 'disponible' => false],
    ['titulo' => 'Drácula', 'paginas' => 418, 'disponible' => true],
    ['titulo' => 'El Hobbit', 'paginas' => 310, 'disponible' => true],
];

function titulosDisponiblesHasta(array $datos, int $maximo): array
{
    if ($maximo < 1) {
        throw new InvalidArgumentException('El máximo debe ser mayor que 0.');
    }

    $seleccion = array_filter($datos, fn (array $d): bool => $d['disponible'] && $d['paginas'] <= $maximo);

    return array_values(array_map(fn (array $d): string => $d['titulo'], $seleccion));
}

final class Libro
{
    public function __construct(
        private string $titulo,
        private int $paginas,
        private bool $disponible,
    ) {}

    public function titulo(): string
    {
        return $this->titulo;
    }

    public function paginas(): int
    {
        return $this->paginas;
    }

    public function estaDisponible(): bool
    {
        return $this->disponible;
    }
}

final class CatalogoService
{
    public function __construct(private array $libros) {}

    public function titulosDisponiblesHasta(int $maximo): array
    {
        if ($maximo < 1) {
            throw new InvalidArgumentException('El máximo debe ser mayor que 0.');
        }

        $seleccion = array_filter(
            $this->libros,
            fn (Libro $l): bool => $l->estaDisponible() && $l->paginas() <= $maximo
        );

        return array_values(array_map(fn (Libro $l): string => $l->titulo(), $seleccion));
    }
}

$libros = array_map(fn (array $d): Libro => new Libro($d['titulo'], $d['paginas'], $d['disponible']), $datos);
$servicio = new CatalogoService($libros);

foreach ([400, 500, 100, 0] as $maximo) {
    try {
        echo "Función $maximo: [" . implode(', ', titulosDisponiblesHasta($datos, $maximo)) . ']' . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "Función $maximo: " . $e->getMessage() . PHP_EOL;
    }

    try {
        echo "Servicio $maximo: [" . implode(', ', $servicio->titulosDisponiblesHasta($maximo)) . ']' . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "Servicio $maximo: " . $e->getMessage() . PHP_EOL;
    }
}
