<?php

declare(strict_types= 1);

use Archivo\Controlador\NaveControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';

$naveControlador = new NaveControlador($factoria);
$naveControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);