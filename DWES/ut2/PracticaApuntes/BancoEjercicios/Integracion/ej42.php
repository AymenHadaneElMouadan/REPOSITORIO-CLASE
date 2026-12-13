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

function seleccionarDesdeEntrada(array $libros, mixed $entrada): array
{
    $maximo = is_string($entrada) ? filter_var($entrada, FILTER_VALIDATE_INT) : false;

    if ($maximo === false || $maximo < 1) {
        echo 'Entrada no válida' . PHP_EOL;
        return [];
    }

    $seleccion = array_filter(
        $libros,
        fn (Libro $l): bool => $l->disponible && $l->paginas <= $maximo
    );

    if ($seleccion === []) {
        echo 'Sin coincidencias' . PHP_EOL;
        return [];
    }

    $titulos = array_map(fn (Libro $l): string => $l->titulo, $seleccion);
    echo implode(', ', $titulos) . PHP_EOL;

    echo 'Alguno con más de 400 páginas: ';
    var_dump(array_any($seleccion, fn (Libro $l): bool => $l->paginas > 400));
    echo 'Todos con páginas positivas: ';
    var_dump(array_all($seleccion, fn (Libro $l): bool => $l->paginas > 0));

    return $seleccion;
}

foreach (['500', '0', 'abc', ['500'], '100'] as $entrada) {
    echo '--- ' . json_encode($entrada) . PHP_EOL;
    seleccionarDesdeEntrada($libros, $entrada);
}

var_dump((int) 'abc');
