<?php

declare(strict_types=1);

require __DIR__ . '/../config/funciones.php';

const MAXIMO_PORTADAS = 3;

function normalizarPortadas(mixed $portadas): ?array
{
    if (!is_array($portadas)) {
        return null;
    }

    $claves = ['name', 'type', 'tmp_name', 'error', 'size'];

    foreach ($claves as $clave) {
        if (!is_array($portadas[$clave] ?? null)) {
            return null;
        }
    }

    $indices = array_keys($portadas['name']);

    foreach ($claves as $clave) {
        if (array_keys($portadas[$clave]) !== $indices) {
            return null;
        }
    }

    $archivos = [];

    foreach ($indices as $i) {
        $archivo = [];

        foreach ($claves as $clave) {
            $archivo[$clave] = $portadas[$clave][$i];
        }

        if (!is_string($archivo['name']) || !is_string($archivo['type']) || !estructuraArchivoValida($archivo)) {
            return null;
        }

        $archivos[$i] = $archivo;
    }

    return $archivos;
}

$errores = [];
$aceptadas = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $archivos = normalizarPortadas($_FILES['portadas'] ?? null);

    if ($archivos === null) {
        $errores['general'] = 'Los archivos no tienen una estructura válida.';
    } elseif (count($archivos) > MAXIMO_PORTADAS) {
        $errores['general'] = 'Puedes enviar como máximo ' . MAXIMO_PORTADAS . ' portadas.';
    } else {
        $validas = [];

        foreach ($archivos as $i => $archivo) {
            $revision = revisarPortada($archivo);

            if ($revision['error'] !== null) {
                $errores[$i] = $revision['error'];
            } elseif ($revision['recibida']) {
                $validas[$i] = $revision;
            }
        }

        if ($errores === []) {
            $movidas = [];

            try {
                foreach ($validas as $i => $revision) {
                    $nombre = generarNombre($revision['extension']);

                    if (isset($_POST['fallo']) && count($movidas) === 1) {
                        throw new RuntimeException('Fallo simulado en el segundo movimiento.');
                    }

                    if (!move_uploaded_file($revision['tmp'], prepararDestino($nombre))) {
                        throw new RuntimeException("No se pudo mover la portada $i.");
                    }

                    $movidas[] = $nombre;
                }

                $aceptadas = $movidas;
            } catch (Random\RandomException | RuntimeException $e) {
                foreach ($movidas as $nombre) {
                    eliminarPortada($nombre);
                }

                $errores['general'] = $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 20</title>
</head>
<body>
    <form method="post" enctype="multipart/form-data">
        <input name="portadas[]" type="file" multiple accept="image/jpeg,image/png,image/webp">
        <label><input type="checkbox" name="fallo" value="1"> Simular fallo en el segundo movimiento</label>
        <button type="submit">Subir</button>
    </form>

    <?php foreach ($errores as $indice => $error): ?>
        <p>Error <?= e((string) $indice) ?>: <?= e($error) ?></p>
    <?php endforeach; ?>

    <?php if ($aceptadas !== []): ?>
        <p>Portadas aceptadas:</p>
        <ul>
            <?php foreach ($aceptadas as $nombre): ?>
                <li><?= e($nombre) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
