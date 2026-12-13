<?php

declare(strict_types=1);

$texto = 'Desarrollo Web con PHP';

echo 'Saber si aparece: str_contains -> ';
var_dump(str_contains($texto, 'Web'));

echo 'Conocer su posición: strpos -> ';
var_dump(strpos($texto, 'Web'));

echo 'Comprobar prefijo: str_starts_with -> ';
var_dump(str_starts_with($texto, 'Desarrollo'));

echo 'Comprobar sufijo: str_ends_with -> ';
var_dump(str_ends_with($texto, 'PHP'));

echo 'Validar formato: preg_match -> ';
var_dump(preg_match('/^LIB-\d{4}-\d{4}$/', 'LIB-2026-0042'));

echo 'Sustituir espacios repetidos: preg_replace -> ';
var_dump(preg_replace('/\s+/', ' ', "a   b \t c"));

echo 'Texto UTF-8: funciones mb_ -> ';
var_dump(mb_strlen('Drácula', 'UTF-8'));
