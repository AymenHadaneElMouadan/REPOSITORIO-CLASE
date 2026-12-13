<?php

declare(strict_types=1);

function sumarPaginas(int ...$paginas): int
{
    return array_sum($paginas);
}

$paginas = [412, 418, 328];

$conUnpacking = sumarPaginas(...$paginas);
$unoAUno = sumarPaginas(412, 418, 328);

echo "$conUnpacking - $unoAUno" . PHP_EOL;
var_dump($conUnpacking === $unoAUno);
