<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

echo 'foreach: mostrar varios datos por libro' . PHP_EOL;
foreach ($libros as $libro) {
    echo "{$libro['id']} | {$libro['titulo']} | {$libro['autor']}" . PHP_EOL;
}

echo PHP_EOL . 'array_filter: seleccionar disponibles' . PHP_EOL;
$disponibles = array_filter($libros, fn (array $l): bool => $l['disponible']);
print_r(array_column($disponibles, 'titulo'));

echo 'array_map: convertir títulos en etiquetas' . PHP_EOL;
$etiquetas = array_map(fn (array $l): string => "<li>{$l['titulo']}</li>", $libros);
print_r($etiquetas);

echo 'array_reduce: sumar páginas' . PHP_EOL;
echo array_reduce($libros, fn (int $total, array $l): int => $total + $l['paginas'], 0) . PHP_EOL;
