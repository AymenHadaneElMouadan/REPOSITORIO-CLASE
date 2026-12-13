<?php

declare(strict_types=1);

final class Autor
{
    public function __construct(public string $nombre) {}
}

final class Categoria
{
    public function __construct(public string $nombre) {}
}

final class Libro
{
    public function __construct(
        public string $titulo,
        public Autor $autor,
        public Categoria $categoria,
    ) {}
}

$autor = new Autor('Frank Herbert');
$categoria = new Categoria('Ciencia ficción');
$libro = new Libro('Dune', $autor, $categoria);

echo $libro->titulo . PHP_EOL;
echo $libro->autor->nombre . PHP_EOL;
echo $libro->categoria->nombre . PHP_EOL;
