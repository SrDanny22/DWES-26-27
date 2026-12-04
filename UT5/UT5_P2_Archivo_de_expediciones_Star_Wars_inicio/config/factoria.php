<?php

declare(strict_types=1);

use Archivo\Infraestructura\ConnectionFactory;

$config = require __DIR__ . '/base_datos.php';
$fabrica = new ConnectionFactory($config);

return $fabrica->crear();