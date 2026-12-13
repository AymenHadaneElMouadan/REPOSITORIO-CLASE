<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$valores = ['titulo' => '', 'paginas' => ''];
$errores = [];
$portadaActual = null;
$guardado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$valores['titulo'], $errorTitulo] = validarTitulo($_POST['titulo'] ?? '');
    [$valores['paginas'], $paginas, $errorPaginas] = validarPaginas($_POST['paginas'] ?? '');
    $portada = revisarPortada($_FILES['portada'] ?? null);

    if ($errorTitulo !== null) {
        $errores['titulo'] = $errorTitulo;
    }

    if ($errorPaginas !== null) {
        $errores['paginas'] = $errorPaginas;
    }

    if ($portada['error'] !== null) {
        $errores['portada'] = $portada['error'];
    }

    if ($errores === [] && $portada['recibida']) {
        try {
            $nombre = generarNombre($portada['extension']);
            $destino = prepararDestino($nombre);

            if (move_uploaded_file($portada['tmp'], $destino)) {
                $portadaActual = $nombre;
            } else {
                $errores['portada'] = 'No se pudo guardar la portada.';
            }
        } catch (Random\RandomException | RuntimeException) {
            $errores['portada'] = 'No se pudo preparar el destino de la portada.';
        }
    }

    $guardado = $errores === [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 17</title>
</head>
<body>
    <?php if ($guardado): ?>
        <p>Libro guardado: <?= e($valores['titulo']) ?> (<?= $paginas ?> páginas)</p>
        <p>Portada: <?= e($portadaActual ?? 'sin portada') ?></p>
    <?php else: ?>
        <form method="post" enctype="multipart/form-data">
            <label for="titulo">Título</label>
            <input id="titulo" name="titulo" value="<?= e($valores['titulo']) ?>">
            <span><?= e($errores['titulo'] ?? '') ?></span>

            <label for="paginas">Páginas</label>
            <input id="paginas" name="paginas" type="number" value="<?= e($valores['paginas']) ?>">
            <span><?= e($errores['paginas'] ?? '') ?></span>

            <label for="portada">Portada</label>
            <input id="portada" name="portada" type="file" accept="image/jpeg,image/png,image/webp">
            <span><?= e($errores['portada'] ?? '') ?></span>

            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
