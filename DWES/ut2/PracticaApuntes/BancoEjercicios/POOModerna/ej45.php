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

    public function cambiarEstado(EstadoEjemplar $estado): void
    {
        $this->estado = $estado;
    }
}

$ejemplares = [
    new Ejemplar('E-01'),
    new Ejemplar('E-02', EstadoEjemplar::Prestado),
    new Ejemplar('E-03', EstadoEjemplar::Perdido),
];

foreach ($ejemplares as $ejemplar) {
    echo "{$ejemplar->codigo()} | {$ejemplar->estado()->name} | {$ejemplar->estado()->value}" . PHP_EOL;
}

$disponibles = array_filter(
    $ejemplares,
    fn (Ejemplar $e): bool => $e->estado() === EstadoEjemplar::Disponible
);

foreach ($disponibles as $ejemplar) {
    echo 'Disponible: ' . $ejemplar->codigo() . PHP_EOL;
}

$e01 = $ejemplares[0];

foreach (['prestado', 'perdido', 'reservado'] as $entrada) {
    $estado = EstadoEjemplar::tryFrom($entrada);

    if ($estado === null) {
        echo "Estado no válido: $entrada" . PHP_EOL;
    } else {
        $e01->cambiarEstado($estado);
    }

    echo "E-01: {$e01->estado()->value}" . PHP_EOL;
}

foreach (EstadoEjemplar::cases() as $caso) {
    $total = count(array_filter($ejemplares, fn (Ejemplar $e): bool => $e->estado() === $caso));
    echo "{$caso->value}: $total" . PHP_EOL;
}
