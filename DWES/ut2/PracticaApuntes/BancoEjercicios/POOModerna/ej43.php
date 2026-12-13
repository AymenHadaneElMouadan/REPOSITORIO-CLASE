<?php

declare(strict_types=1);

final class Libro
{
    private int $id;
    private string $titulo;
    private int $paginas;
    private bool $disponible = true;

    public function __construct(int $id, string $titulo, int $paginas)
    {
        $titulo = trim($titulo);

        if ($id <= 0 || $titulo === '' || $paginas <= 0) {
            throw new InvalidArgumentException('Datos del libro no válidos.');
        }

        $this->id = $id;
        $this->titulo = $titulo;
        $this->paginas = $paginas;
    }

    public function id(): int
    {
        return $this->id;
    }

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

    public function prestar(): void
    {
        if (!$this->disponible) {
            throw new LogicException("{$this->titulo} ya está prestado.");
        }

        $this->disponible = false;
    }

    public function devolver(): void
    {
        $this->disponible = true;
    }
}

function estado(Libro $libro): string
{
    return $libro->titulo() . ': ' . ($libro->estaDisponible() ? 'disponible' : 'prestado');
}

$dune = new Libro(10, 'Dune', 412);
$solaris = new Libro(20, 'Solaris', 216);

foreach ([$dune, $solaris] as $libro) {
    echo "{$libro->id()} | {$libro->titulo()} | {$libro->paginas()} páginas" . PHP_EOL;
}

$dune->prestar();
echo estado($dune) . ' / ' . estado($solaris) . PHP_EOL;

$dune->devolver();
echo estado($dune) . ' / ' . estado($solaris) . PHP_EOL;

try {
    $dune->prestar();
    $dune->prestar();
} catch (LogicException $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo estado($dune) . PHP_EOL;

try {
    new Libro(30, 'Drácula', 0);
} catch (InvalidArgumentException $e) {
    echo 'Rechazado: ' . $e->getMessage() . PHP_EOL;
}
