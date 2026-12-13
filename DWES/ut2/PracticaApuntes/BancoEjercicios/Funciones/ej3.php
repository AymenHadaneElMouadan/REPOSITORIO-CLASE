<?php

declare(strict_types=1);

$factor = 3;

$multiplicarClosure = function (int $n) use ($factor): int {
    return $n * $factor;
};

$multiplicar = fn (int $n): int => $n * $factor;

echo $multiplicarClosure(7) . PHP_EOL;
echo $multiplicar(7) . PHP_EOL;
echo 'La arrow function captura $factor automáticamente por valor.' . PHP_EOL;
