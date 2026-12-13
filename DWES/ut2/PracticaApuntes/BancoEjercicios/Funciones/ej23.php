<?php

declare(strict_types=1);

function ficha(string $titulo, string $autor): string
{
    return "$titulo, de $autor";
}

echo ficha(autor: 'Frank Herbert', titulo: 'Dune') . PHP_EOL;
