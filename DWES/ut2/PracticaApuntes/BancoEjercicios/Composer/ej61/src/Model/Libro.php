<?php

declare(strict_types=1);

namespace App\Model;

use App\Exception\LibroNoDisponibleException;
use InvalidArgumentException;

final class Libro
{
    private string $titulo;

    public function __construct(
        private int $id,
        string $titulo,
        private int $paginas,
        private bool $disponible = true,
    ) {
        $titulo = trim($titulo);

        if ($id <= 0 || $titulo === '' || $paginas <= 0) {
            throw new InvalidArgumentException('Datos del libro no válidos.');
        }

        $this->titulo = $titulo;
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
            throw new LibroNoDisponibleException("{$this->titulo} no está disponible.");
        }

        $this->disponible = false;
    }

    public function devolver(): void
    {
        $this->disponible = true;
    }
}
