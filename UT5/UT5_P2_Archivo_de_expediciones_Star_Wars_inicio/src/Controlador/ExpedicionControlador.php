<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Soporte\Vista;

final class ExpedicionControlador {
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo !== 'GET') {
            Vista::error(405, 'Método no soportado');
            return;
        }

        $pdo = $this->factoria->crear();
        $expedicionRepositorio = new ExpedicionRepositorio($pdo);

        Vista::mostrar('expediciones/listado', [
            'titulo' => 'Expediciones',
            'expediciones' => $expedicionRepositorio->listar()
        ]);
    }
}