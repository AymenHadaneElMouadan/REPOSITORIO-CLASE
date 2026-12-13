<?php

declare(strict_types=1);

namespace Inventario\Repositorio;

use Inventario\Modelo\Equipo;
use LogicException;
use PDO;

final class EquipoRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    /** @return array<string, string> Categorías indexadas por código. */
    public function listarCategorias(): array
    {
        $consulta = $this->pdo->query('SELECT codigo, nombre 
                                        FROM categorias 
                                        ORDER BY nombre');

        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    /** @return list<array{id: int, nombre: string}> */
    public function listarPorCategoria(string $categoria): array{
        // TODO 04. Consultar el listado para una categoría y devolver las filas.
        $consulta = $this->pdo->prepare('SELECT codigo, nombre 
                                            FROM equipos 
                                            WHERE categoria_codigo = :categoria 
                                            ORDER BY codigo ');
        $consulta->execute(['categoria' => $categoria]);

        return $consulta->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    public function buscarPorId(int $id): ?Equipo{
        // TODO 05. Buscar por ID y, si hay una fila, convertirla en un Equipo.
        $consulta = $this->pdo->prepare('SELECT codigo, nombre 
                                        FROM equipos e 
                                        JOIN categorias c ON c.codigo = e.categoria_codigo 
                                        JOIN ubicaciones u ON u.codigo = e.ubicacion_id 
                                        WHERE id = :id');
        $consulta->execute(['id' => $id]);

        $equipo = $consulta->fetch();
        if($equipo === false)
                return null;
        return new Equipo(
            (int) $equipo['id'],
            $equipo['equipo_nombre'],
            $equipo['categoria_condigo'],
            $equipo['categoria_nombre'],
            $equipo['ubicacion_nombre'],
            $equipo['observaciones']
        );
    }

}
