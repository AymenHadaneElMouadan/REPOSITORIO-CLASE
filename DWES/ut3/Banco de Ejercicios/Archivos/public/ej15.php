<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$datos = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $portada = $_FILES['portada'] ?? null;
    $revision = revisarPortada($portada);

    $datos = [
        'name' => is_array($portada) ? (string) ($portada['name'] ?? '') : '',
        'type' => is_array($portada) ? (string) ($portada['type'] ?? '') : '',
        'MIME detectado' => estructuraArchivoValida($portada) && $portada['error'] === UPLOAD_ERR_OK
            ? (string) detectarMime($portada['tmp_name'])
            : '',
        'resultado' => $revision['error'] ?? ($revision['recibida'] ? 'Aceptada como ' . $revision['extension'] : 'Sin archivo'),
    ];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 15</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input name="portada" type="file">
        <button type="submit">Comprobar</button>
    </form>

    <?php if ($datos !== null): ?>
        <ul>
            <?php foreach ($datos as $clave => $valor): ?>
                <li><?= e($clave) ?>: <?= e($valor) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
