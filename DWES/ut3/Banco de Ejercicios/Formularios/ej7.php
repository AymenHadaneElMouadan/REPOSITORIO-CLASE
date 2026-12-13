<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

function validarPaginas(mixed $valor): array
{
    if (!is_string($valor)) {
        return ['', null, 'Debe ser texto.'];
    }

    $texto = trim($valor);
    $numero = filter_var($texto, FILTER_VALIDATE_INT);

    if ($numero === false) {
        return [$texto, null, 'Debe ser un número entero.'];
    }

    if ($numero < 1 || $numero > 3000) {
        return [$texto, null, 'Debe estar entre 1 y 3000.'];
    }

    return [$texto, $numero, null];
}

$paginasControl = '';
$paginas = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$paginasControl, $paginas, $error] = validarPaginas($_POST['paginas'] ?? '');
}

$conversion = (int) '12abc';
$pruebas = ['1', '3000', '0', '3001', '12abc', '12.5', ['412']];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 7</title>
</head>
<body>
    <p>(int) "12abc" = <?= $conversion ?></p>

    <form method="post">
        <label for="paginas">Páginas</label>
        <input id="paginas" name="paginas" value="<?= e($paginasControl) ?>">
        <span><?= e($error ?? '') ?></span>
        <button type="submit">Enviar</button>
    </form>

    <?php if ($paginas !== null): ?>
        <p>Número aceptado: <?= $paginas ?></p>
    <?php endif; ?>

    <table>
        <tr><th>Entrada</th><th>Control</th><th>Entero</th><th>Error</th></tr>
        <?php foreach ($pruebas as $prueba): ?>
            <?php [$control, $numero, $mensaje] = validarPaginas($prueba); ?>
            <tr>
                <td><?= e(json_encode($prueba)) ?></td>
                <td>[<?= e($control) ?>]</td>
                <td><?= $numero ?? '-' ?></td>
                <td><?= e($mensaje ?? '') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
