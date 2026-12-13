<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

function validarFecha(mixed $valor): array
{
    if (!is_string($valor)) {
        return [null, 'Debe ser texto.'];
    }

    $texto = trim($valor);

    if ($texto === '') {
        return [null, null];
    }

    try {
        $fecha = DateTimeImmutable::createFromFormat('!Y-m-d', $texto);
    } catch (ValueError) {
        $fecha = false;
    }

    if ($fecha === false || $fecha->format('Y-m-d') !== $texto) {
        return [null, 'Fecha no válida.'];
    }

    return [$fecha, null];
}

$fechaTexto = '';
$fecha = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valor = $_POST['fechaAlta'] ?? '';
    $fechaTexto = is_string($valor) ? trim($valor) : '';
    [$fecha, $error] = validarFecha($valor);
}

$pruebas = ['', '2026-10-24', '2026-02-31', '24/10/2026', ['2026-10-24']];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 10</title>
</head>
<body>
    <form method="post">
        <label for="fechaAlta">Fecha de alta</label>
        <input id="fechaAlta" name="fechaAlta" value="<?= e($fechaTexto) ?>">
        <span><?= e($error ?? '') ?></span>
        <button type="submit">Enviar</button>
    </form>

    <?php if ($fecha !== null): ?>
        <p>Fecha aceptada: <?= e($fecha->format('d/m/Y')) ?></p>
    <?php endif; ?>

    <table>
        <tr><th>Entrada</th><th>Resultado</th></tr>
        <?php foreach ($pruebas as $prueba): ?>
            <?php [$resultado, $mensaje] = validarFecha($prueba); ?>
            <tr>
                <td><?= e(json_encode($prueba)) ?></td>
                <td><?= e($mensaje ?? ($resultado === null ? 'null' : get_class($resultado) . ' ' . $resultado->format('Y-m-d'))) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
