<?php

declare(strict_types= 1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Soporte\{Vista, Entrada};
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Seguridad\Sesion;
use PDOException;

final class BaseControlador {
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void {
        if (!Acceso::consultar()) {
            return;
        }

        if($metodo === 'POST') {
            if (!Acceso::gestionar()) {
                return;
            }

            $accion = $post['accion'] ?? null;
            if ($accion === 'crear') {
                $this->crear($post);
            } elseif ($accion === 'borrar') {
                $this->borrar($post);   
            } elseif ($accion === 'editar') {
                $this->actualizar($post);
            } else {
                Vista::error(400, 'La acción no es válida');
            }
            return;
        }

        if ($metodo !== 'GET') {
            Vista::error(405, 'Método no soportado');
            return;
        }

        if (($consulta['accion'] ?? null) === 'editar') {
            if (!Acceso::gestionar()) {
                return;
            }

            $this->mostrarEdicion($consulta['id'] ?? null);
            return;
        }

        if (($consulta['accion'] ?? null) === 'nueva') {
            if (!Acceso::gestionar()) {
                return;
            }
            $planetaRepositorio = new PlanetaRepositorio($this->factoria->crear());
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Alta de base',
                'planetas' => $planetaRepositorio->listar(),
                'error' => null
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('bases/listado', [
                'titulo' => 'Bases',
                'bases' => $baseRepositorio->listar()
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $base = $baseRepositorio->buscar($id);
        if ($base === null) {
            Vista::error(404, 'No hay ninguna base con ese id');
            return;
        }

        Vista::mostrar('bases/ficha', [
            'titulo' => $base['nombre'],
            'base' => $base
        ]);
    }

    private function crear(array $post): void {
        if (($post['accion'] ?? null) !== 'crear') {
            Vista::error(400, 'La acción no es válida');
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Alta de base',
                'planetas'=> $planetaRepositorio->listar(),
                'error' => 'Escribe un nombre correcto'
            ], 422);
            return;
        }

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        if ($planetaId === null || $planetaRepositorio->buscar($planetaId) === null) {
            Vista::mostrar('bases/formulario', [
                'titulo' => 'Alta de base',
                'planetas' => $planetaRepositorio->listar(),
                'error' => 'Elige un planeta correcto'
            ], 422);
            return;
        }

        $baseRepositorio = new BaseRepositorio($pdo);
        $id = $baseRepositorio->crear(['nombre' => $nombre, 'planeta_id' => $planetaId]);
        Sesion::avisar('Base creada');
        Vista::redirigir('/bases.php?id=' . $id);
    }

    private function borrar(array $post): void {
        if (($post['accion'] ?? null) !== 'borrar') {
            Vista::error(400, 'La acción no es válida');
            return;
        }

        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);

        try {
            $borrados = $baseRepositorio->borrar($id);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23503') {
                throw $e;
            }

            Vista::error(409, 'No se puede borrar: la base tiene expediciones asociadas');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ninguna base con ese id');
            return;
        }

        Sesion::avisar('Base borrada');
        Vista::redirigir('/bases.php');
    }

    private function mostrarEdicion(mixed $id, ?string $error = null, int $estado = 200): void {
        $id = Entrada::id($id);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();
        $baseRepositorio = new BaseRepositorio($pdo);
        $base = $baseRepositorio->buscar($id);

        if ($base === null) {
            Vista::error(404, 'Base no encontrada');
            return;
        }

        Vista::mostrar('bases/formulario', [
            'titulo' => 'Editar base',
            'base' => $base,
            'planetas'=> (new PlanetaRepositorio($pdo)->listar()),
            'error' => $error
        ], $estado);
    }

    private function actualizar(array $post): void {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            $this->mostrarEdicion($id, 'Escribe un nombre correcto', 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        $planetaId = Entrada::id($post['planeta_id'] ?? null);
        if ($planetaId === null || $planetaRepositorio->buscar($planetaId) === null) {
            $this->mostrarEdicion($id, 'Elige un planeta correcto',422);
            return;
        }
        
        $baseRepositorio = new BaseRepositorio($pdo);
        if ($baseRepositorio->actualizar($id, ['nombre' => $nombre, 'planeta_id' => $planetaId]) === 0) {
            Vista::error(404, 'Base no encontrada');
            return;
        }

        Sesion::avisar('Base actualizada');
        Vista::redirigir('/bases.php?id=' . $id);
    }
}