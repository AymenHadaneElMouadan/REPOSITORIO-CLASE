<?php

declare(strict_types=1);

final class Libro
{
    public function __construct(
        public int $id,
        public string $titulo,
        public int $paginas,
        public bool $disponible = true,
    ) {}
}

$datos = [
    ['id' => 10, 'titulo' => 'Dune', 'paginas' => 412, 'disponible' => true],
    ['id' => 20, 'titulo' => 'Drácula', 'paginas' => 418, 'disponible' => false],
    ['id' => 30, 'titulo' => '1984', 'paginas' => 328, 'disponible' => true],
    ['id' => 40, 'titulo' => 'It', 'paginas' => 1504, 'disponible' => true],
];

$libros = array_map(
    fn (array $d): Libro => new Libro(
        titulo: $d['titulo'],
        id: $d['id'],
        disponible: $d['disponible'],
        paginas: $d['paginas'],
    ),
    $datos
);

usort($libros, fn (Libro $a, Libro $b): int => $a->paginas <=> $b->paginas);

foreach ($libros as $clave => $libro) {
    echo "$clave: {$libro->titulo} (id {$libro->id})" . PHP_EOL;
}

$total = array_reduce($libros, fn (int $suma, Libro $libro): int => $suma + $libro->paginas, 0);
echo "Total: $total" . PHP_EOL;

usort($libros, fn (Libro $a, Libro $b): int => $b->paginas <=> $a->paginas);

foreach ($libros as $clave => $libro) {
    echo "$clave: {$libro->titulo} (id {$libro->id})" . PHP_EOL;
}
