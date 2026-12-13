<?php

declare(strict_types=1);

require_once __DIR__ . '/clases.php';

$autor = new Autor('Frank Herbert', 'AUT-01');
$categoria = new Categoria('Ciencia ficción');

$dune = new Libro('Dune', $autor, $categoria);
$mesias = new Libro('El mesías de Dune', $autor, $categoria);

echo $dune->ficha() . PHP_EOL;
echo $mesias->ficha() . PHP_EOL;

$categoria->renombrar('Narrativa');

echo $dune->ficha() . PHP_EOL;
echo $mesias->ficha() . PHP_EOL;
