<?php

use function Archivo\Soporte\h;

$seccion = 'planeta';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <p>
        Planeta <?= h($datos['planeta']['nombre']); ?>
        con ID <?= h($datos['planeta']['id']); ?>
    </p>
</section>

<?php require dirname(__DIR__). '/pie.php'; ?>