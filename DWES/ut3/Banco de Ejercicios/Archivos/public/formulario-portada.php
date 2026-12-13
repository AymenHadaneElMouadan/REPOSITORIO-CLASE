<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$portadaActual = isset($_POST['conservar']) ? guardarPortadaPrueba() : null;
$valores = ['titulo' => '', 'paginas' => ''];
$errores = [];
$errorPortada = null;
$erroresGenerales = [];
$datos = null;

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

    $errorPortada = $portada['error'];

    if ($errores === [] && $errorPortada === null && $portada['recibida']) {
        try {
            $nombre = generarNombre($portada['extension']);

            if (move_uploaded_file($portada['tmp'], prepararDestino($nombre))) {
                $portadaActual = $nombre;
            } else {
                $erroresGenerales[] = 'No se pudo guardar la portada.';
            }
        } catch (Random\RandomException | RuntimeException) {
            $erroresGenerales[] = 'No se pudo preparar el destino de la portada.';
        }
    }

    if ($errores === [] && $errorPortada === null && $erroresGenerales === []) {
        $datos = ['titulo' => $valores['titulo'], 'paginas' => $paginas, 'portada' => $portadaActual];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 21</title>
</head>
<body>
    <?php if ($datos !== null): ?>
        <p>Libro guardado: <?= e($datos['titulo']) ?> (<?= $datos['paginas'] ?> páginas)</p>
        <?php if ($datos['portada'] !== null): ?>
            <p>Portada: <?= e($datos['portada']) ?></p>
            <img src="/portada.php?nombre=<?= e(rawurlencode($datos['portada'])) ?>" alt="Portada" width="100">
        <?php else: ?>
            <p>Sin portada</p>
        <?php endif; ?>
        <p><a href="formulario-portada.php">Nuevo libro</a></p>
    <?php else: ?>
        <?php foreach ($erroresGenerales as $error): ?>
            <p><?= e($error) ?></p>
        <?php endforeach; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="titulo">Título</label>
            <input id="titulo" name="titulo" value="<?= e($valores['titulo']) ?>">
            <span><?= e($errores['titulo'] ?? '') ?></span>

            <label for="paginas">Páginas</label>
            <input id="paginas" name="paginas" type="number" value="<?= e($valores['paginas']) ?>">
            <span><?= e($errores['paginas'] ?? '') ?></span>

            <label for="portada">Portada</label>
            <input id="portada" name="portada" type="file" accept="image/jpeg,image/png,image/webp">
            <span><?= e($errorPortada ?? '') ?></span>

            <label><input type="checkbox" name="conservar" value="1"> Partir de una portada anterior A</label>

            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
