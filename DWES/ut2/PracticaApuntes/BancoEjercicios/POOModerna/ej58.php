<?php

declare(strict_types=1);

enum EstadoEjemplar: string
{
    case Disponible = 'disponible';
    case Prestado = 'prestado';
    case Perdido = 'perdido';
}

final class Ejemplar
{
    public function __construct(
        private string $codigo,
        private EstadoEjemplar $estado = EstadoEjemplar::Disponible,
    ) {}

    public function codigo(): string
    {
        return $this->codigo;
    }

    public function estado(): EstadoEjemplar
    {
        return $this->estado;
    }

    public function prestar(): void
    {
        if ($this->estado !== EstadoEjemplar::Disponible) {
            throw new LogicException("{$this->codigo} no se puede prestar.");
        }

        $this->estado = EstadoEjemplar::Prestado;
    }

    public function devolver(): void
    {
        if ($this->estado !== EstadoEjemplar::Prestado) {
            throw new LogicException("{$this->codigo} no se puede devolver.");
        }

        $this->estado = EstadoEjemplar::Disponible;
    }

    public function marcarPerdido(): void
    {
        if ($this->estado === EstadoEjemplar::Perdido) {
            throw new LogicException("{$this->codigo} ya está perdido.");
        }

        $this->estado = EstadoEjemplar::Perdido;
    }
}

function mostrar(Ejemplar $ejemplar): void
{
    echo $ejemplar->codigo() . ': ' . $ejemplar->estado()->value . PHP_EOL;
}

$e01 = new Ejemplar('E-01');

foreach (['prestar', 'devolver', 'prestar', 'marcarPerdido'] as $operacion) {
    $e01->$operacion();
    mostrar($e01);
}

try {
    $e01->devolver();
} catch (LogicException $e) {
    echo $e->getMessage() . PHP_EOL;
}

$e02 = new Ejemplar('E-02');

try {
    $e02->devolver();
} catch (LogicException $e) {
    echo $e->getMessage() . PHP_EOL;
}

mostrar($e01);
mostrar($e02);
