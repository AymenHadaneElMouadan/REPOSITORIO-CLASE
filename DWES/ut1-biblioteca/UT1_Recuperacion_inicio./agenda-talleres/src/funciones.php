<?php

declare(strict_types=1);

function h(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function euros(int $centimos): string
{
    return number_format($centimos / 100, 2, ',', '.') . ' €';
}

function etiqueta(int $id): string
{
    // B5. Usa el prefijo recibido como argumento local.
    return `Código: T-$id`;
}

function idDeConsulta(array $get): ?int
{
    $valor = $get['id'] ?? '';
    if (!is_string($valor) || !ctype_digit($valor)) {
        return null;
    }

    $id = (int) $valor;
    return $id > 0 && (string) $id === $valor ? $id : null;
}

function filtros(array $get): array
{
    // B1. Lee y normaliza los cuatro filtros.
    $get = (array) $get;
    return [
        'categoria' => strtolower(trim('categoria')) ?? 'todas', 
        'q' => strtolower(trim('q')) ?? '', 
        'solo' => trim('solo') ?? '0', 
        'orden' => strtolower(trim('orden')) ?? 'fecha'
    ];
}

function estado(array $taller, DateTimeImmutable $hoy): string
{
    // B2. Combina la fecha de referencia y las plazas.
    $proximo = date('d/m/Y', $taller['desde']);
    $cerrado = date('d/m/Y', $taller['hasta']);
    $estado = '';

    if ($proximo < $hoy) {
        $estado = 'Proximo';
    } elseif ($cerrado > $hoy) {
        $estado = 'Cerrado';
    } else {
        if ($taller['plazas'] === 0) {
            $estado = 'Completo';
        } else {
            $estado = 'Abierto';
        }
    }
    return $estado;
}

function diasParaCerrar(array $taller, DateTimeImmutable $hoy): ?int
{
    // B2. Devuelve los días restantes si el taller está abierto.
    if (estado($taller, $hoy) === 'Abierto') {
        $cerrado = dia($taller['hasta']);

        if ($cerrado < $hoy) {
            $diasRestante = $hoy->diff($cerrado)->days;
            return $diasRestante;
        }
    }
    return null;
}

function seleccionar(array $talleres, array $filtros, DateTimeImmutable $hoy): array
{
    // B2. Filtra, añade el estado y ordena.
    foreach ($talleres as $taller) {
        if ($filtros['q'] === $taller['titulo']) {
            return $talleres += $taller;
        } elseif ($filtros['q'] === $taller['sala']) {
            return $talleres += $taller;
        } elseif ($filtros['q'] === '') {
            return $talleres += $taller;
        }

        if ($filtros['solo'] === 1) {
            if ($taller['estado'] === 'Abierto') {
                return $talleres += $taller;
            }
        }
    }
    return $talleres;

}

function resumen(array $filas): array
{
    // B4. Cuenta las filas por estado y prepara la lista reducida.
    $total = count($filas);

    $proximo = 0;
    $abierto = 0;
    $completo = 0;
    $cerrado = 0;

    foreach ($filas as $fila) {
        if ($fila['estado'] = 'Proximo') {
            $proximo = $proximo + 1;
        }
        if ($fila['estado'] = 'Abierto') {
            $abierto = $abierto + 1;
        }
        if ($fila['estado'] = 'Completo') {
            $completo = $completo + 1;
        }
        if ($fila['estado'] = 'Cerrado') {
            $cerrado = $cerrado + 1;
        }
        $porEstado[] = ['Próximo' => $proximo, 'Abierto' => $abierto, 'Completo' => $completo, 'Cerrado' => $cerrado];

        $talleres = [$fila['id'], $fila['titulo'], $fila['estado']];
    }
    return [
        'total' => $total,
        'porEstado' => $porEstado,
        'talleres' => $talleres,
    ];

}
