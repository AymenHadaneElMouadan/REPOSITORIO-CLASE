<?php

declare(strict_types=1);

namespace Tests;

use App\Model\Libro;
use App\Model\LibroNoDisponibleException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

final class LibroTest extends TestCase
{
    public function testConservaTitulo(): void
    {
        $libro = new Libro('Dune', 'Frank Herbert', 412);

        $this->assertSame('Dune', $libro->titulo());
    }

    public function testPrestarLoDejaNoDisponible(): void
    {
        $libro = new Libro('Dune', 'Frank Herbert', 412);

        $libro->prestar();

        $this->assertFalse($libro->estaDisponible());
    }

    public function testConservaPaginasComoEntero(): void
    {
        $libro = new Libro('Dune', 'Frank Herbert', 412);

        $this->assertSame(412, $libro->paginas());
        $this->assertEquals('412', $libro->paginas());
        $this->assertNotSame('412', $libro->paginas());
    }

    public function testSegundoPrestamoLanzaExcepcion(): void
    {
        $libro = new Libro('Dune', 'Frank Herbert', 412);
        $libro->prestar();

        $this->expectException(LibroNoDisponibleException::class);
        $libro->prestar();
    }

    public function testTituloVacioLanzaExcepcion(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Libro('', 'Frank Herbert', 412);
    }

    public function testPaginasNegativasLanzaExcepcion(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Libro('Dune', 'Frank Herbert', -5);
    }
}
