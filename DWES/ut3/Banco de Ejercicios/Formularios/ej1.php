<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 1</title>
</head>
<body>
    <p><a href="ej1.php?q=Dune">GET ej1.php?q=Dune</a></p>

    <form method="post" action="ej1.php?id=3">
        <input type="hidden" name="titulo" value="Solaris">
        <button type="submit">POST ej1.php?id=3 con titulo=Solaris</button>
    </form>

    <p>REQUEST_METHOD: <?= e($_SERVER['REQUEST_METHOD']) ?></p>
    <p>$_GET:</p>
    <pre><?= e(var_export($_GET, true)) ?></pre>
    <p>$_POST:</p>
    <pre><?= e(var_export($_POST, true)) ?></pre>
</body>
</html>
