<?php

declare(strict_types=1);

$texto = "Desarrollo   Web\t\tcon\n\nPHP";

echo preg_replace('/\s+/', ' ', $texto) . PHP_EOL;
