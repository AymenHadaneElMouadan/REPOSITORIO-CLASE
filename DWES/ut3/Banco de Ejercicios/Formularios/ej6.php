<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

function validarTitulo(mixed $valor): array
{
    if (!is_string($valor)) {
        return ['', 'Debe ser texto.'];
    }

    $titulo = trim($valor);

    if ($titulo === '') {
        return [$titulo, 'El título es obligatorio.'];
    }

    if (mb_strlen($titulo, 'UTF-8') > 120) {
        return [$titulo, 'El título no puede superar 120 caracteres.'];
    }

    return [$titulo, null];
}

function validarAutor(mixed $valor): array
{
    if (!is_string($valor)) {
        return ['', 'Debe ser texto.'];
    }

    $autor = trim($valor);

    return [$autor, $autor === '' ? 'El autor es obligatorio.' : null];
}

$titulo = '';
$autor = '';
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$titulo, $errorTitulo] = validarTitulo($_POST['titulo'] ?? '');
    [$autor, $errorAutor] = validarAutor($_POST['autor'] ?? '');

    if ($errorTitulo !== null) {
        $errores['titulo'] = $errorTitulo;
    }

    if ($errorAutor !== null) {
        $errores['autor'] = $errorAutor;
    }
}

$pruebas = [
    'titulo ""' => validarTitulo(''),
    'titulo "   "' => validarTitulo('   '),
    'titulo "A"' => validarTitulo('A'),
    'titulo 120' => validarTitulo(str_repeat('a', 120)),
    'titulo 121' => validarTitulo(str_repeat('a', 121)),
    'titulo array' => validarTitulo(['Dune']),
    'autor ""' => validarAutor(''),
    'autor "  Ursula K. Le Guin  "' => validarAutor('  Ursula K. Le Guin  '),
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
</head>
<body>
    <form method="post">
        <label for="titulo">Título</label>
        <input id="titulo" name="titulo" value="<?= e($titulo) ?>">
        <span><?= e($errores['titulo'] ?? '') ?></span>

        <label for="autor">Autor</label>
        <input id="autor" name="autor" value="<?= e($autor) ?>">
        <span><?= e($errores['autor'] ?? '') ?></span>

        <button type="submit">Enviar</button>
    </form>

    <table>
        <tr><th>Caso</th><th>Valor normalizado</th><th>Resultado</th></tr>
        <?php foreach ($pruebas as $caso => [$valor, $error]): ?>
            <tr>
                <td><?= e($caso) ?></td>
                <td>[<?= e(mb_strimwidth($valor, 0, 30, '...')) ?>]</td>
                <td><?= e($error ?? 'Aceptado') ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
