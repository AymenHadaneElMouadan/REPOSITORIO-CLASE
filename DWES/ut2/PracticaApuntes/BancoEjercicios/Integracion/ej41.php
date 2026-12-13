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

    public function prestar(): void
    {
        $this->disponible = false;
    }

    public function devolver(): void
    {
        $this->disponible = true;
    }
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

$disponibles = array_filter($libros, fn (Libro $l): bool => $l->disponible);

$encontrado = array_find($libros, fn (Libro $l): bool => $l->id === 10);
$encontrado?->prestar();

var_dump($encontrado->disponible);
var_dump($libros[0]->disponible);
var_dump($disponibles[0]->disponible);
echo 'Disponibles antes: ' . implode(', ', array_map(fn (Libro $l): string => $l->titulo, $disponibles)) . PHP_EOL;

$actualizados = array_filter($libros, fn (Libro $l): bool => $l->disponible);
echo 'Disponibles ahora: ' . implode(', ', array_map(fn (Libro $l): string => $l->titulo, $actualizados)) . PHP_EOL;

$noExiste = array_find($libros, fn (Libro $l): bool => $l->id === 99);
echo $noExiste?->titulo ?? 'Libro no encontrado';
echo PHP_EOL;
