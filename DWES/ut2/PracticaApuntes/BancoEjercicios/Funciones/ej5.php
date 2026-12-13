<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

$textos = array_map(
    fn (array $libro): string => "{$libro['titulo']} - {$libro['paginas']} páginas",
    $libros
);

print_r($textos);
