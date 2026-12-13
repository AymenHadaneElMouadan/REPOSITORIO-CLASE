<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$existentes = array_values(array_filter(scandir(DIRECTORIO_PORTADAS), 'nombrePortadaValido'));
$existente = $existentes[0] ?? guardarPortadaPrueba();

$pruebas = [
    'existente' => $existente,
    'inexistente' => str_repeat('a', 32) . '.png',
    'ruta peligrosa' => '../secreto.txt',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 18</title>
</head>
<body>
    <?php foreach ($pruebas as $caso => $nombre): ?>
        <p><?= e($caso) ?>: <?= e($nombre) ?></p>
        <img src="/portada.php?nombre=<?= e(rawurlencode($nombre)) ?>" alt="Portada <?= e($caso) ?>" width="100">
    <?php endforeach; ?>
</body>
</html>
