<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

const GENEROS = ['ciencia' => 'Ciencia', 'fantasia' => 'Fantasía', 'terror' => 'Terror'];

$genero = '';
$destacado = false;
$observaciones = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valorGenero = $_POST['genero'] ?? '';

    if (is_string($valorGenero) && in_array($valorGenero, array_keys(GENEROS), true)) {
        $genero = $valorGenero;
    } else {
        $errores['genero'] = 'Elige un género válido.';
    }

    $valorDestacado = $_POST['destacado'] ?? null;

    if ($valorDestacado === null) {
        $destacado = false;
    } elseif ($valorDestacado === '1') {
        $destacado = true;
    } else {
        $errores['destacado'] = 'Valor de destacado no válido.';
    }

    $valorObservaciones = $_POST['observaciones'] ?? '';

    if (is_string($valorObservaciones)) {
        $observaciones = $valorObservaciones;
    } else {
        $errores['observaciones'] = 'Debe ser texto.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
</head>
<body>
    <form method="post">
        <label for="genero">Género</label>
        <select id="genero" name="genero">
            <option value="">Elige</option>
            <?php foreach (GENEROS as $valor => $texto): ?>
                <option value="<?= e($valor) ?>" <?= $genero === $valor ? 'selected' : '' ?>><?= e($texto) ?></option>
            <?php endforeach; ?>
            <option value="aventura">Aventura (no válido)</option>
        </select>
        <span><?= e($errores['genero'] ?? '') ?></span>

        <label>
            <input type="checkbox" name="destacado" value="1" <?= $destacado ? 'checked' : '' ?>>
            Destacado
        </label>
        <span><?= e($errores['destacado'] ?? '') ?></span>

        <label for="observaciones">Observaciones</label>
        <textarea id="observaciones" name="observaciones"><?= e($observaciones) ?></textarea>
        <span><?= e($errores['observaciones'] ?? '') ?></span>

        <button type="submit">Enviar</button>
    </form>

    <form method="post">
        <input type="hidden" name="genero[]" value="ciencia">
        <input type="hidden" name="destacado" value="2">
        <input type="hidden" name="observaciones[]" value="x">
        <button type="submit">Enviar arrays y valores no válidos</button>
    </form>
</body>
</html>
