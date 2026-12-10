<?php

$seccion = 'planetas';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR)?>
        <p><a class="boton" href="/planetas.php?accion=nueva">Alta de planetas</a></p>
    <?php endif; ?>
    <?php if ($datos['planetas'] === []): ?>
        <p>No hay datos registrados</p>
    <?php else: ?>
        <ul>
            <?php foreach ($datos['plaentas'] as $planeta): ?>
                <li>
                    <a href="/plaentas.php?id=<?= h($planeta['id']) ?>">
                        <?= h($planeta['nombre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>