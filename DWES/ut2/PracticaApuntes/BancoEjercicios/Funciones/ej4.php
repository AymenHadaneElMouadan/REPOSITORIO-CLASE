<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

$disponibles = array_filter($libros, fn (array $libro): bool => $libro['disponible']);

print_r($disponibles);
echo 'Claves conservadas: ' . implode(', ', array_keys($disponibles)) . PHP_EOL;
print_r(array_values($disponibles));
