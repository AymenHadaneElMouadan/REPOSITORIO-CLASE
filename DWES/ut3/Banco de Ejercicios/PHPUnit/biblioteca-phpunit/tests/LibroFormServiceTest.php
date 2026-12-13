<?php

declare(strict_types=1);

namespace Tests;

use App\Service\LibroFormService;
use App\Service\Validator;
use DateTimeImmutable;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class LibroFormServiceTest extends TestCase
{
    private const ENTRADA = [
        'titulo' => 'Dune',
        'autor' => 'Frank Herbert',
        'paginas' => '412',
        'genero' => 'ciencia',
        'fechaAlta' => '',
    ];

    private function procesar(array $cambios): array
    {
        $servicio = new LibroFormService(new Validator());

        return $servicio->procesar(array_replace(self::ENTRADA, $cambios));
    }

    public static function paginas(): array
    {
        return [
            'mínimo' => ['1', true],
            'máximo' => ['3000', true],
            'cero' => ['0', false],
            'por encima' => ['3001', false],
            'con letras' => ['12abc', false],
            'decimal' => ['12.5', false],
            'array' => [['412'], false],
        ];
    }

    #[DataProvider('paginas')]
    public function testPaginas(mixed $paginas, bool $aceptada): void
    {
        $resultado = $this->procesar(['paginas' => $paginas]);

        $this->assertSame(!$aceptada, isset($resultado['errores']['paginas']));

        if ($aceptada) {
            $this->assertSame((int) $paginas, $resultado['datos']['paginas']);
        } else {
            $this->assertNull($resultado['datos']);
        }
    }

    public function testEntradaValidaCompleta(): void
    {
        $resultado = $this->procesar(['titulo' => '  Dune  ']);

        $this->assertSame('412', $resultado['valores']['paginas']);
        $this->assertSame(412, $resultado['datos']['paginas']);
        $this->assertSame('Dune', $resultado['valores']['titulo']);
        $this->assertSame('Dune', $resultado['datos']['titulo']);
        $this->assertSame([], $resultado['errores']);
        $this->assertNull($resultado['datos']['fechaAlta']);
    }

    public function testFechaValida(): void
    {
        $resultado = $this->procesar(['fechaAlta' => '2026-10-24']);

        $this->assertInstanceOf(DateTimeImmutable::class, $resultado['datos']['fechaAlta']);
        $this->assertSame('2026-10-24', $resultado['datos']['fechaAlta']->format('Y-m-d'));
    }

    public function testFechaImposible(): void
    {
        $resultado = $this->procesar(['fechaAlta' => '2026-02-31']);

        $this->assertArrayHasKey('fechaAlta', $resultado['errores']);
        $this->assertNull($resultado['datos']);
    }

    public function testTituloDe120Caracteres(): void
    {
        $resultado = $this->procesar(['titulo' => str_repeat('a', 120)]);

        $this->assertSame([], $resultado['errores']);
    }

    public function testTituloDe121Caracteres(): void
    {
        $resultado = $this->procesar(['titulo' => str_repeat('a', 121)]);

        $this->assertArrayHasKey('titulo', $resultado['errores']);
    }

    public function testTituloArrayConservaErrorDeTipo(): void
    {
        $resultado = $this->procesar(['titulo' => ['Dune']]);

        $this->assertSame('Debe ser texto.', $resultado['errores']['titulo']);
        $this->assertSame('', $resultado['valores']['titulo']);
    }

    public function testGeneroNoValido(): void
    {
        $resultado = $this->procesar(['genero' => 'aventura']);

        $this->assertArrayHasKey('genero', $resultado['errores']);
        $this->assertNull($resultado['datos']);
    }
}
