<?php

declare(strict_types=1);

require_once __DIR__ . '/clases.php';

$libro = new Libro('Dune', new Autor('Frank Herbert', 'AUT-01'), new Categoria('Ciencia ficción'));
$libro->categoria = new Categoria('Narrativa');
