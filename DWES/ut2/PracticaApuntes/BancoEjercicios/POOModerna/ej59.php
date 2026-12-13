<?php

declare(strict_types=1);

class OperacionBibliotecaException extends RuntimeException
{
}

final class LibroNoDisponibleException extends OperacionBibliotecaException
{
}

final class Libro
{
    public function __construct(
        private string $titulo,
        private bool $disponible = true,
    ) {}

    public function titulo(): string
    {
        return $this->titulo;
    }

    public function estaDisponible(): bool
    {
        return $this->disponible;
    }

    public function prestar(): void
    {
        if (!$this->disponible) {
            throw new LibroNoDisponibleException("{$this->titulo} no está disponible.");
        }

        $this->disponible = false;
    }
}

function prestarPorId(array $libros, int $id): void
{
    if ($id <= 0) {
        throw new InvalidArgumentException('El id debe ser positivo.');
    }

    if (!isset($libros[$id])) {
        throw new OperacionBibliotecaException('No existe el libro.');
    }

    $libros[$id]->prestar();
}

$libros = [
    10 => new Libro('Dune'),
    20 => new Libro('Solaris', false),
];

foreach ([10, 10, 20, 99, 0] as $id) {
    try {
        prestarPorId($libros, $id);
        echo 'Préstamo realizado' . PHP_EOL;
    } catch (LibroNoDisponibleException $e) {
        echo "Id $id no disponible: " . $e->getMessage() . PHP_EOL;
    } catch (OperacionBibliotecaException $e) {
        echo "Id $id rechazado: " . $e->getMessage() . PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "Id $id no válido: " . $e->getMessage() . PHP_EOL;
    } finally {
        echo "Fin de operación $id" . PHP_EOL;
    }
}

foreach ($libros as $libro) {
    echo $libro->titulo() . ': ' . ($libro->estaDisponible() ? 'disponible' : 'prestado') . PHP_EOL;
}
