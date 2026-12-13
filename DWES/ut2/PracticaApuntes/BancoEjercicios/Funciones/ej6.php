<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

$total = array_reduce(
    $libros,
    function (int $acumulador, array $libro): int {
        $nuevo = $acumulador + $libro['paginas'];
        echo "$acumulador + {$libro['paginas']} = $nuevo" . PHP_EOL;
        return $nuevo;
    },
    0
);

echo "Total de páginas: $total" . PHP_EOL;
