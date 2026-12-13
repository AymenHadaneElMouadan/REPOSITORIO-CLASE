<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

$actual = $_POST['actual'] ?? null;
$portadaActual = nombrePortadaValido($actual) ? $actual : guardarPortadaPrueba();
$fichas = ['otra ficha' => null];
$mensajes = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $portada = revisarPortada($_FILES['portada'] ?? null);

    if ($portada['error'] !== null) {
        $mensajes[] = $portada['error'] . ' Se conserva la portada anterior.';
    } elseif (!$portada['recibida']) {
        $mensajes[] = 'No se ha enviado portada. Se conserva la anterior.';
    } else {
        $anterior = $portadaActual;
        $nueva = null;

        try {
            $nueva = generarNombre($portada['extension']);

            if (!move_uploaded_file($portada['tmp'], prepararDestino($nueva))) {
                throw new RuntimeException('No se pudo mover la portada.');
            }

            $portadaActual = $nueva;

            if (isset($_POST['fallo'])) {
                throw new RuntimeException('Fallo simulado al confirmar el cambio.');
            }

            $mensajes[] = 'Portada sustituida.';

            if (!in_array($anterior, $fichas, true)) {
                eliminarPortada($anterior);
            }
        } catch (Random\RandomException | RuntimeException $e) {
            $portadaActual = $anterior;

            if ($nueva !== null) {
                eliminarPortada($nueva);
            }

            $mensajes[] = 'No se pudo cambiar la portada: ' . $e->getMessage();
        }
    }
}

$archivos = array_values(array_filter(scandir(DIRECTORIO_PORTADAS), 'nombrePortadaValido'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 19</title>
</head>
<body>
    <?php foreach ($mensajes as $mensaje): ?>
        <p><?= e($mensaje) ?></p>
    <?php endforeach; ?>

    <p>Portada actual: <?= e($portadaActual) ?></p>
    <img src="/portada.php?nombre=<?= e(rawurlencode($portadaActual)) ?>" alt="Portada actual" width="100">

    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="actual" value="<?= e($portadaActual) ?>">
        <input name="portada" type="file" accept="image/jpeg,image/png,image/webp">
        <label><input type="checkbox" name="fallo" value="1"> Simular fallo al confirmar</label>
        <button type="submit">Sustituir</button>
    </form>

    <p>Archivos en storage/portadas:</p>
    <ul>
        <?php foreach ($archivos as $archivo): ?>
            <li><?= e($archivo) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
