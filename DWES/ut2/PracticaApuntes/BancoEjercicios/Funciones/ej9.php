<?php

declare(strict_types=1);

$ejemplares = [
    'Dune' => 3,
    'Drácula' => 0,
    '1984' => 0,
];

$titulo = array_find_key($ejemplares, fn (int $n): bool => $n === 0);
var_dump($titulo);

$conStock = ['Dune' => 3, '1984' => 2];
var_dump(array_find_key($conStock, fn (int $n): bool => $n === 0));
