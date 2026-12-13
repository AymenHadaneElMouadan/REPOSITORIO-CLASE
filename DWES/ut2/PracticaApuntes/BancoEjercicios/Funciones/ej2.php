<?php

declare(strict_types=1);

$iva = 0.04;

$precioFinal = function (float $precio) use ($iva): float {
    return $precio * (1 + $iva);
};

echo 'Precio final: ' . $precioFinal(100.0) . PHP_EOL;
