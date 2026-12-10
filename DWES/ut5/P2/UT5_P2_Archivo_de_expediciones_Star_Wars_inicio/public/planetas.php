<?php

declare(strict_types=1);

use Archivo\Controlador\PlanetasControlador;
require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';

$planetaControlador = new PlanetasControlador($factoria);
$planetaControlador->mostrar($_SERVER('REQUEST METHOD'), $_GET, $_POST);