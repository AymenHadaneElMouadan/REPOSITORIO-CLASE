<?php

declare(strict_types=1);

final class Libro
{
    public string $titulo;
    public string $autor;
    public int $paginas;
    public bool $disponible;

    public function __construct(string $titulo, string $autor, int $paginas, bool $disponible)
    {
        $this->titulo = $titulo;
        $this->autor = $autor;
        $this->paginas = $paginas;
        $this->disponible = $disponible;
    }
}

$datos = [
    'titulo' => 'Dune',
    'autor' => 'Frank Herbert',
    'paginas' => 412,
    'disponible' => true,
];

$libro = new Libro($datos['titulo'], $datos['autor'], $datos['paginas'], $datos['disponible']);

echo $libro->titulo . PHP_EOL;
echo $libro->autor . PHP_EOL;
echo $libro->paginas . PHP_EOL;
echo ($libro->disponible ? 'Disponible' : 'Prestado') . PHP_EOL;
