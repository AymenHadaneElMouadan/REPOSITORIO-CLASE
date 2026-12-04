<?php

declare(strict_types=1);

namespace Inventario\Infraestructura;

use LogicException;
use PDO;

final class ConnectionFactory
{
    /** @param array{host: string, puerto: string, base: string, usuario: string, contrasena: string} $config */
    public function __construct(private readonly array $config)
    {
    }

    public function crear(array $config): PDO
    {
        // TODO 03. Construir el DSN pgsql, configurar el PDO y devolverlo.
        $dsn = sprintf(
            'pgsql:host%s;port=%s;dbname=%s',
            $config['DB_HOST'],
            $config['DB_PORT'],
            $config['DB_NAME']
        );

        return new PDO($dsn, $config['$DB_USER'], $config['DB_PASSWORD'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
}
