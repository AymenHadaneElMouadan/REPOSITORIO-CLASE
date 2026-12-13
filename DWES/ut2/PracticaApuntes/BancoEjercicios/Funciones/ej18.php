<?php

declare(strict_types=1);

$texto = '  DRÁCULA  ';

$recortado = trim($texto);
echo "[$recortado]" . PHP_EOL;

$minusculas = mb_strtolower($recortado, 'UTF-8');
echo "[$minusculas]" . PHP_EOL;

echo mb_strlen($minusculas, 'UTF-8') . PHP_EOL;
