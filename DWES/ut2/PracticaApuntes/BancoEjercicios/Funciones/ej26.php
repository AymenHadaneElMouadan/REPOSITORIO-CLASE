<?php

declare(strict_types=1);

function mostrar(mixed $valor): string
{
    if (is_bool($valor)) {
        return $valor ? 'sí' : 'no';
    }

    return (string) $valor;
}

echo mostrar(true) . PHP_EOL;
echo mostrar(42) . PHP_EOL;
echo mostrar('Dune') . PHP_EOL;
echo 'mixed desactiva la comprobación de tipos; si el tipo se conoce conviene declararlo.' . PHP_EOL;
