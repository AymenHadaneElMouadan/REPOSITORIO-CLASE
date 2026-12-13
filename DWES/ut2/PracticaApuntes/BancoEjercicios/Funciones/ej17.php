<?php

declare(strict_types=1);

$codigo = 'LIB-2026-0042';

echo substr($codigo, 0, 3) . PHP_EOL;
echo substr($codigo, -4) . PHP_EOL;

echo mb_substr('Drácula', 0, 3, 'UTF-8') . PHP_EOL;
echo substr('Drácula', 0, 3) . PHP_EOL;

echo 'mb_substr cuenta caracteres; substr cuenta bytes y puede cortar la á por la mitad.' . PHP_EOL;
