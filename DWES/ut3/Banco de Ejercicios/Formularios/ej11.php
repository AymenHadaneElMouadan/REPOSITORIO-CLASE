<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

$valores = ['titulo' => '', 'paginas' => ''];
$errores = [];
$datos = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $paginas = $_POST['paginas'] ?? '';

    if (!is_string($titulo)) {
        $errores['titulo'] = 'Debe ser texto.';
    } else {
        $valores['titulo'] = trim($titulo);

        if ($valores['titulo'] === '') {
            $errores['titulo'] = 'El título es obligatorio.';
        } elseif (mb_strlen($valores['titulo'], 'UTF-8') > 120) {
            $errores['titulo'] = 'El título no puede superar 120 caracteres.';
        }
    }

    if (!is_string($paginas)) {
        $errores['paginas'] = 'Debe ser texto.';
    } else {
        $valores['paginas'] = trim($paginas);
        $numero = filter_var($valores['paginas'], FILTER_VALIDATE_INT);

        if ($numero === false || $numero < 1 || $numero > 3000) {
            $errores['paginas'] = 'Introduce un entero entre 1 y 3000.';
        }
    }

    if ($errores === []) {
        $datos = ['titulo' => $valores['titulo'], 'paginas' => $numero];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 11</title>
</head>
<body>
    <?php if ($datos !== null): ?>
        <p>Libro guardado: <?= e($datos['titulo']) ?> (<?= $datos['paginas'] ?> páginas)</p>
        <p><a href="ej11.php">Nuevo libro</a></p>
    <?php else: ?>
        <form method="post">
            <label for="titulo">Título</label>
            <input id="titulo" name="titulo" value="<?= e($valores['titulo']) ?>">
            <span><?= e($errores['titulo'] ?? '') ?></span>

            <label for="paginas">Páginas</label>
            <input id="paginas" name="paginas" type="number" value="<?= e($valores['paginas']) ?>">
            <span><?= e($errores['paginas'] ?? '') ?></span>

            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
