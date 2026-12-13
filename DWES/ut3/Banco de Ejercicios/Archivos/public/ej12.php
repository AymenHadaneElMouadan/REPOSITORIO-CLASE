<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$resultado = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = $_POST['titulo'] ?? '';
    $portada = $_FILES['portada'] ?? null;

    $resultado = [
        'titulo' => is_string($titulo) ? $titulo : 'no es texto',
        'estructura valida' => estructuraArchivoValida($portada) ? 'sí' : 'no',
        'name (cliente)' => var_export($portada['name'] ?? null, true),
        'type (cliente)' => var_export($portada['type'] ?? null, true),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 12</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <label for="titulo">Título</label>
        <input id="titulo" name="titulo">
        <label for="portada">Portada</label>
        <input id="portada" name="portada" type="file" accept="image/jpeg,image/png,image/webp">
        <button type="submit">Enviar portada</button>
    </form>

    <form method="post" enctype="multipart/form-data">
        <input name="titulo" value="Dune">
        <input name="portada[]" type="file" accept="image/jpeg,image/png,image/webp">
        <button type="submit">Enviar portada[]</button>
    </form>

    <?php if ($resultado !== null): ?>
        <ul>
            <?php foreach ($resultado as $clave => $valor): ?>
                <li><?= e($clave) ?>: <?= e($valor) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
