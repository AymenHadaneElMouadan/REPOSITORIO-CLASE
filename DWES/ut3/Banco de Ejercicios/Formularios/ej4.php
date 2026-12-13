<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';

$q = '';
$error = null;
$valor = $_GET['q'] ?? '';

if (is_string($valor)) {
    $q = trim($valor);
} else {
    $error = 'Entrada no válida.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4</title>
</head>
<body>
    <form method="get" action="ej4.php">
        <label for="q">Buscar</label>
        <input id="q" name="q" type="search" value="<?= e($q) ?>">
        <button type="submit">Buscar</button>
    </form>

    <?php if ($error !== null): ?>
        <p><?= e($error) ?></p>
    <?php else: ?>
        <p>Búsqueda: <?= e($q) ?></p>
    <?php endif; ?>

    <p>
        <a href="ej4.php">Sin q</a> |
        <a href="ej4.php?q=Dune">q=Dune</a> |
        <a href="ej4.php?q[]=Dune">q[]=Dune</a>
    </p>
</body>
</html>
