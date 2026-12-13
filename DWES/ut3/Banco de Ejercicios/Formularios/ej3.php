<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

$titulo = '';
$errores = [];
$esPost = $_SERVER['REQUEST_METHOD'] === 'POST';

if ($esPost) {
    $valor = $_POST['titulo'] ?? '';

    if (is_string($valor)) {
        $titulo = trim($valor);
    } else {
        $errores['titulo'] = 'Debe ser texto.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 3</title>
</head>
<body>
    <form method="post">
        <label for="titulo">Título</label>
        <input id="titulo" name="titulo" type="text" value="<?= e($titulo) ?>">
        <?php if (isset($errores['titulo'])): ?>
            <span><?= e($errores['titulo']) ?></span>
        <?php endif; ?>
        <button type="submit">Enviar</button>
    </form>

    <form method="post">
        <button type="submit">POST sin titulo</button>
    </form>

    <form method="post">
        <input type="hidden" name="titulo[]" value="Dune">
        <button type="submit">POST con titulo[]=Dune</button>
    </form>

    <?php if ($esPost): ?>
        <p>Valor preparado: [<?= e($titulo) ?>]</p>
    <?php endif; ?>
</body>
</html>
