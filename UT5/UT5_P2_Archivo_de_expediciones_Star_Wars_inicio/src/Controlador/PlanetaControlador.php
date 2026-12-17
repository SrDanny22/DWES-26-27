<?php

declare(strict_types= 1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Seguridad\Acceso;
use Archivo\Soporte\{Vista, Entrada};
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Sesion;
use Archivo\Repositorio\BaseRepositorio;
use PDOException;

final class PlanetaControlador {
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

            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => null
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        if (!isset($consulta['id'])) {
            Vista::mostrar('planetas/listado', [
                'titulo' => 'Planetas',
                'planetas' => $planetaRepositorio->listar()
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $planeta = $planetaRepositorio->buscar($id);
        if ($planeta === null) {
            Vista::error(404, 'No hay ningún planeta con ese id');
            return;
        }

        $baseRepositorio = new BaseRepositorio($pdo);

        Vista::mostrar('planetas/ficha', [
            'titulo' => $planeta['nombre'],
            'planeta' => $planeta,
            'bases' => $baseRepositorio->listarPorPlaneta($id)
        ]);
    }

    private function crear(array $post): void {
        if (($post['accion'] ?? null) !== 'crear') {
            Vista::error(400, 'La acción no es válida');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('planetas/formulario', [
                'titulo' => 'Alta de planeta',
                'error' => 'Escribe un nombre correcto'
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $id = $planetaRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Planeta creado');
        Vista::redirigir('/planetas.php?id=' . $id);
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
        $planetaRepositorio = new PlanetaRepositorio($pdo);

        try {
            $borrados = $planetaRepositorio->borrar($id);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23503') {
                throw $e;
            }

            Vista::error(409, 'No se puede borrar: el planeta tiene bases asociadas');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ningún planeta con ese id');
            return;
        }

        Sesion::avisar('Planeta borrado');
        Vista::redirigir('/planetas.php');
    }

    private function mostrarEdicion(mixed $id, ?string $error = null, int $estado = 200): void {
        $id = Entrada::id($id);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();
        $planetaRepositorio = new PlanetaRepositorio($pdo);
        $planeta = $planetaRepositorio->buscar($id);

        if ($planeta === null) {
            Vista::error(404, 'Planeta no encontrado');
            return;
        }

        Vista::mostrar('planetas/formulario', [
            'titulo' => 'Editar planeta',
            'planeta' => $planeta,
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
        if ($planetaRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'Planeta no encontrado');
            return;
        }

        Sesion::avisar('Planeta actualizado');
        Vista::redirigir('/planetas.php?id=' . $id);
    }
}