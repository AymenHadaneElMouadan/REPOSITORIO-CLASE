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

function buscar(array $libros, string $texto): array
{
    $busqueda = mb_strtolower(trim($texto), 'UTF-8');

    $encontrados = array_filter(
        $libros,
        fn (Libro $libro): bool => str_contains(mb_strtolower($libro->titulo, 'UTF-8'), $busqueda)
    );

    return array_map(
        fn (Libro $libro): string => "{$libro->titulo} - {$libro->paginas} páginas",
        $encontrados
    );
}

foreach (['  DRÁ  ', 'xyz'] as $texto) {
    $etiquetas = buscar($libros, $texto);

    if ($etiquetas === []) {
        echo 'Sin resultados' . PHP_EOL;
    }

    foreach ($etiquetas as $etiqueta) {
        echo $etiqueta . PHP_EOL;
    }
}
