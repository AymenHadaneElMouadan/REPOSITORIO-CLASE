<?php

declare(strict_types=1);

function aplicar(int $n, callable $callback): int
{
    return $callback($n);
}

function doble(int $n): int
{
    return $n * 2;
}

function cuadrado(int $n): int
{
    return $n * $n;
}

echo 'aplicar(5, doble) = ' . aplicar(5, 'doble') . PHP_EOL;
echo 'aplicar(5, cuadrado) = ' . aplicar(5, 'cuadrado') . PHP_EOL;
