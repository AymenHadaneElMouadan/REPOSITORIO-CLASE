<?php

declare(strict_types=1);

namespace Tests;

use App\Model\Libro;
use PHPUnit\Framework\TestCase;

final class LibroSetUpTest extends TestCase
{
    private Libro $libro;

    protected function setUp(): void
    {
        $this->libro = new Libro('Dune', 'Frank Herbert', 412);
    }

    public function testEstaDisponibleAlCrearlo(): void
    {
        $this->assertTrue($this->libro->estaDisponible());
    }

    public function testDejaDeEstarDisponibleAlPrestarlo(): void
    {
        $this->libro->prestar();

        $this->assertFalse($this->libro->estaDisponible());
    }
}
