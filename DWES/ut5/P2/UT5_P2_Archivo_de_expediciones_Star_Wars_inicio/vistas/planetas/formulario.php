<?php

$seccion = 'planetas';
$plaenta = $datos['planeta'] ?? [];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="campos panel" action="planeta.php" method="post">
    <input type="hidden" name="accion" value="crear">
    <label for="nombre">Nombre del planeta</label>
    <input id="nombre" type="text" name="nombre">   
    <button type="submit">crear</button>
</form>