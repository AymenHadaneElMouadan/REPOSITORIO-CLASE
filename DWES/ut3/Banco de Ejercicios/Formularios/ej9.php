<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

function describir(string|false|null $resultado): string
{
    if ($resultado === null) {
        return 'null: el campo no ha llegado';
    }

    if ($resultado === false) {
        return 'false: correo no válido';
    }

    return 'válido: ' . $resultado;
}

$resultados = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resultados['filter_input'] = describir(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));

    $valor = $_POST['email'] ?? null;

    if ($valor === null) {
        $resultados['filter_var'] = describir(null);
    } elseif (!is_string($valor)) {
        $resultados['filter_var'] = 'Debe ser texto.';
    } else {
        $resultados['filter_var'] = describir(filter_var(trim($valor), FILTER_VALIDATE_EMAIL));
    }

    $_POST['email'] = 'cambiado@example.org';
    $resultados['filter_input tras cambiar $_POST'] = describir(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 9</title>
</head>
<body>
    <form method="post">
        <label for="email">Correo</label>
        <input id="email" name="email" type="text">
        <button type="submit">Enviar</button>
    </form>

    <?php foreach (['lector@example.org', '  lector@example.org  ', 'lector@'] as $prueba): ?>
        <form method="post">
            <input type="hidden" name="email" value="<?= e($prueba) ?>">
            <button type="submit">Probar "<?= e($prueba) ?>"</button>
        </form>
    <?php endforeach; ?>

    <form method="post">
        <button type="submit">Enviar sin email</button>
    </form>

    <ul>
        <?php foreach ($resultados as $variante => $resultado): ?>
            <li><?= e($variante) ?>: <?= e($resultado) ?></li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
