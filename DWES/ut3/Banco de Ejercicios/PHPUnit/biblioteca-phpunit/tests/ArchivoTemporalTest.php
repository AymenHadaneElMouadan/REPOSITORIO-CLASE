<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;

final class ArchivoTemporalTest extends TestCase
{
    private string $ruta;

    protected function setUp(): void
    {
        $this->ruta = tempnam(sys_get_temp_dir(), 'biblio');
    }

    protected function tearDown(): void
    {
        if (is_file($this->ruta)) {
            unlink($this->ruta);
        }

        $this->assertFileDoesNotExist($this->ruta);
    }

    public function testEscribeEnElArchivoTemporal(): void
    {
        file_put_contents($this->ruta, 'Dune');

        $this->assertSame('Dune', file_get_contents($this->ruta));
    }
}
