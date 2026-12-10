<?php

declare(strict_types=1);

use Archivo\Infraestructura\FactoriaPDO;

// arranque.php ya ha cargado el .env en $_ENV.
return new FactoriaPDO([
    'host' => $_ENV['DB_HOST'],
    'puerto' => $_ENV['DB_PORT'],
    'base' => $_ENV['DB_NAME'],
    'usuario' => $_ENV['DB_USER'],
    'contrasena' => $_ENV['DB_PASSWORD'],
]);

return $fabrica;
