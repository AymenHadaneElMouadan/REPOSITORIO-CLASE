<?php

declare(strict_types=1);

require __DIR__ . '/datos.php';

$titulos = array_column($libros, 'titulo');
print_r($titulos);

$porId = array_column($libros, null, 'id');
print_r($porId);
