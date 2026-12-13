<?php

declare(strict_types=1);

require_once __DIR__ . '/clases.php';

final class Comic extends RecursoBiblioteca
{
    public function tipo(): string
    {
        return 'comic';
    }

    public function origen(): string
    {
        return 'Otra';
    }
}
