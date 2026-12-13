<?php

declare(strict_types=1);

require __DIR__ . '/funciones.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Libro recibido</title>
</head>
<body>
    <pre><?= e(var_export($_POST, true)) ?></pre>
    <p>Tipo de paginas: <?= e(gettype($_POST['paginas'] ?? null)) ?></p>
    <p><a href="ej2.php">Volver</a></p>
</body>
</html>
