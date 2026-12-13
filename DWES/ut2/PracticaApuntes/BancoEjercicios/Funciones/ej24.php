<?php

declare(strict_types=1);

function normalizarId(int|string $id): int
{
    return (int) $id;
}

function etiqueta(?string $titulo): string
{
    return $titulo ?? 'Sin título';
}

var_dump(normalizarId(7));
var_dump(normalizarId('42'));
echo etiqueta('Dune') . PHP_EOL;
echo etiqueta(null) . PHP_EOL;
