<?php

declare(strict_types=1);

use Archivo\Seguridad\Sesion;

// Cuentas ficticias para el servidor local de aula.
return [
    'lector' => [
        'rol' => Sesion::LECTOR,
        'hash' => '$2y$12$Y1vJDlpGxn6yrNp7P7FgV.WvgvYG6RV8yVz8Vug.11M3tJK0NCvr.',
    ],
    'gestor' => [
        'rol' => Sesion::GESTOR,
        'hash' => '$2y$12$Y1vJDlpGxn6yrNp7P7FgV.WvgvYG6RV8yVz8Vug.11M3tJK0NCvr.',
    ],
];
