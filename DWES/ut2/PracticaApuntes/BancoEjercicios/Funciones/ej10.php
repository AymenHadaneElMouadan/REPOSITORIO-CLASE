<?php

declare(strict_types=1);

$paginas = [412, 418, 328, 1504];

var_dump(array_any($paginas, fn (int $p): bool => $p > 1000));
var_dump(array_all($paginas, fn (int $p): bool => $p > 0));
