<?php

declare(strict_types=1);

final class Libro
{
    public function __construct(
        public string $titulo,
        public int $paginas,
    ) {
        if (trim($titulo) === '' || $paginas <= 0) {
            throw new InvalidArgumentException('Título vacío o páginas no válidas.');
        }
    }
}

$libro = new Libro('Dune', 412);
echo "{$libro->titulo} - {$libro->paginas}" . PHP_EOL;

$casos = [['   ', 100], ['Solaris', 0], ['Solaris', -5]];

foreach ($casos as [$titulo, $paginas]) {
    try {
        $invalido = new Libro($titulo, $paginas);
    } catch (InvalidArgumentException $e) {
        echo "Rechazado ('$titulo', $paginas): " . $e->getMessage() . PHP_EOL;
    }
}

$libro->paginas = 0;
echo "Tras asignar directamente: {$libro->paginas}" . PHP_EOL;
