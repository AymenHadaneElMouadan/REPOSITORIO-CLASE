<?php

declare(strict_types=1);

namespace Tests;

use App\Service\PortadaValidator;
use PHPUnit\Framework\TestCase;

final class PortadaValidatorTest extends TestCase
{
    private PortadaValidator $validador;

    protected function setUp(): void
    {
        $this->validador = new PortadaValidator();
    }

    public function testAceptaUnByte(): void
    {
        $this->assertNull($this->validador->validar(1, 'image/jpeg'));
    }

    public function testAceptaDosMiB(): void
    {
        $this->assertNull($this->validador->validar(2 * 1024 * 1024, 'image/jpeg'));
    }

    public function testRechazaDosMiBMasUno(): void
    {
        $this->assertNotNull($this->validador->validar(2 * 1024 * 1024 + 1, 'image/jpeg'));
    }

    public function testAceptaPng(): void
    {
        $this->assertNull($this->validador->validar(1000, 'image/png'));
    }

    public function testRechazaTextoPlano(): void
    {
        $this->assertNotNull($this->validador->validar(1000, 'text/plain'));
    }
}
