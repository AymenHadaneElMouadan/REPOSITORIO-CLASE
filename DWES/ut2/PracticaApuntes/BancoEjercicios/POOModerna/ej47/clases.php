<?php

declare(strict_types=1);

abstract class RecursoBiblioteca
{
    private int $id;
    protected string $titulo;

    public function __construct(int $id, string $titulo)
    {
        if ($id <= 0 || trim($titulo) === '') {
            throw new InvalidArgumentException('Id o título no válidos.');
        }

        $this->id = $id;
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

    abstract public function tipo(): string;

    final public function origen(): string
    {
        return 'Biblioteca';
    }
}

final class Libro extends RecursoBiblioteca
{
    private int $paginas;

    public function __construct(int $id, string $titulo, int $paginas)
    {
        if ($paginas <= 0) {
            throw new InvalidArgumentException('Páginas no válidas.');
        }

        parent::__construct($id, $titulo);
        $this->paginas = $paginas;
    }

    public function tipo(): string
    {
        return 'libro';
    }

    public function ficha(): string
    {
        return "{$this->titulo} - {$this->paginas} páginas";
    }
}

final class Revista extends RecursoBiblioteca
{
    private int $numero;

    public function __construct(int $id, string $titulo, int $numero)
    {
        if ($numero <= 0) {
            throw new InvalidArgumentException('Número no válido.');
        }

        parent::__construct($id, $titulo);
        $this->numero = $numero;
    }

    public function tipo(): string
    {
        return 'revista';
    }

    public function ficha(): string
    {
        return "{$this->titulo} - número {$this->numero}";
    }
}
