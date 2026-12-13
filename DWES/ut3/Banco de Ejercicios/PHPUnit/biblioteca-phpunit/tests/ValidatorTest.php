<?php

declare(strict_types=1);

namespace Tests;

use App\Service\Validator;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ValidatorTest extends TestCase
{
    public static function titulosVacios(): array
    {
        return [
            'cadena vacía' => [''],
            'espacios' => ['   '],
            'tabulación' => ["\t"],
        ];
    }

    #[DataProvider('titulosVacios')]
    public function testTituloRequerido(string $titulo): void
    {
        $validator = new Validator();

        $this->assertSame('Escribe el título.', $validator->requerido($titulo, 'Escribe el título.'));
    }

    public function testTituloConTextoNoDevuelveError(): void
    {
        $validator = new Validator();

        $this->assertNull($validator->requerido('Dune', 'Escribe el título.'));
    }
}
