<?php

declare(strict_types=1);

use PDO;

final class PlanetaRepositorio{
    public function __construct(private readonly PDO $pdo){}

    public function listar(): array{
        $consulta = $this->pdo->query('SELECT nombre, id FROM planetas ORDER BY nombre, id');
        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array{
        $consulta = $this->pdo->prepare('SELECT nombre, id FROM planetas WHERE id = :id');
        $consulta->execute(['id' => $id]);
        $planetas = $consulta->fetch();
        return $planetas === false ? null : $planetas;
    }

    public function crear(array $datos): int {
        $consulta = $this->pdo->prepare('
            INSERT INTO planetas (nombre) VALUES (:nombre) RETURNING ID');
        $consulta-> execute([':nombre '=> $datos['nombre']]);
        return (int) $consulta->fetchColumn();
    }
}