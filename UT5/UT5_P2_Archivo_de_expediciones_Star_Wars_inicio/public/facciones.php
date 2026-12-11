<?php

declare(strict_types= 1);

use Archivo\Controlador\FaccionControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';

$faccionControlador = new FaccionControlador($factoria);
$faccionControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);