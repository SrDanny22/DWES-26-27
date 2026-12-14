<?php

declare(strict_types= 1);

use Archivo\Controlador\PersonajeControlador;

require dirname(__DIR__) . '/config/arranque.php';

$factoria = require dirname(__DIR__) . '/config/factoria.php';

$personajeControlador = new PersonajeControlador($factoria);
$personajeControlador->mostrar($_SERVER['REQUEST_METHOD'], $_GET, $_POST);