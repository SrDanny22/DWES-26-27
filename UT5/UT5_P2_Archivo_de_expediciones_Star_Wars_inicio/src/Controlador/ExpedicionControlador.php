<?php

declare(strict_types=1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Repositorio\BaseRepositorio;
use Archivo\Repositorio\ExpedicionRepositorio;
use Archivo\Repositorio\FaccionRepositorio;
use Archivo\Repositorio\NaveRepositorio;
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Repositorio\PlanetaRepositorio;
use Archivo\Seguridad\Acceso;
use Archivo\Seguridad\Sesion;
use Archivo\Servicio\ExpedicionServicio;
use Archivo\Soporte\{Vista, Entrada};
use PDO;

final class ExpedicionControlador {
    public function __construct(private readonly FactoriaPDO $factoria) {}

    public function mostrar(string $metodo, array $consulta, array $post): void {
        if (!Acceso::consultar()) {
            return;
        }

        if ($metodo === 'POST') {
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

            $this->mostrarAlta($this->factoria->crear());
            return;
        }

        if (!isset($consulta['id'])) {
            $this->mostrarListado($consulta);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $expedicionRepositorio = new ExpedicionRepositorio($this->factoria->crear());
        $expedicion = $expedicionRepositorio->buscar($id);
        if ($expedicion === null) {
            Vista::error(404, 'No hay ninguna expedición con ese id');
            return;
        }

        Vista::mostrar('expediciones/ficha', [
            'titulo' => $expedicion['nombre'],
            'expedicion' => $expedicion,
            'tripulacion' => $expedicionRepositorio->listarTripulacion($id)
        ]);
    }

    private function mostrarListado(array $consulta): void {
        $planetaId = null;
        if (($consulta['planeta_id'] ?? '') !== '') {
            $planetaId = Entrada::id($consulta['planeta_id']);
            if ($planetaId === null) {
                Vista::error(400, 'El identificador del planeta no es correcto');
                return;
            }
        }

        $faccionId = null;
        if (($consulta['faccion_id'] ?? '') !== '') {
            $faccionId = Entrada::id($consulta['faccion_id']);
            if ($faccionId === null) {
                Vista::error(400, 'El identificador de la facción no es correcto');
                return;
            }
        }

        $pdo = $this->factoria->crear();

        Vista::mostrar('expediciones/listado', [
            'titulo' => 'Expediciones',
            'expediciones' => (new ExpedicionRepositorio($pdo))->listar($planetaId, $faccionId),
            'planetas' => (new PlanetaRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'planeta_id' => $planetaId,
            'faccion_id' => $faccionId
        ]);
    }

    private function mostrarAlta(PDO $pdo, ?string $error = null, int $estado = 200): void {
        Vista::mostrar('expediciones/formulario', [
            'titulo' => 'Alta de expedición',
            'participaciones' => [],
            'bases' => (new BaseRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'naves' => (new NaveRepositorio($pdo))->listar(),
            'personajes' => (new PersonajeRepositorio($pdo))->listar(),
            'error' => $error
        ], $estado);
    }

    private function crear(array $post): void {
        $pdo = $this->factoria->crear();

        $error = null;
        $datos = $this->validar($pdo, $post, $error);
        if ($datos === null) {
            $this->mostrarAlta($pdo, $error, 422);
            return;
        }

        $id = (new ExpedicionServicio($pdo))->guardar($datos, null);
        Sesion::avisar('Expedición creada');
        Vista::redirigir('/expediciones.php?id=' . $id);
    }

    private function borrar(array $post): void {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $expedicionServicio = new ExpedicionServicio($this->factoria->crear());
        if ($expedicionServicio->borrar($id) === 0) {
            Vista::error(404, 'No hay ninguna expedición con ese id');
            return;
        }

        Sesion::avisar('Expedición borrada');
        Vista::redirigir('/expediciones.php');
    }

    private function mostrarEdicion(mixed $id, ?string $error = null, int $estado = 200): void {
        $id = Entrada::id($id);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();
        $expedicionRepositorio = new ExpedicionRepositorio($pdo);
        $expedicion = $expedicionRepositorio->buscar($id);

        if ($expedicion === null) {
            Vista::error(404, 'Expedición no encontrada');
            return;
        }

        Vista::mostrar('expediciones/formulario', [
            'titulo' => 'Editar expedición',
            'expedicion' => $expedicion,
            'participaciones' => $expedicionRepositorio->listarTripulacion($id),
            'bases' => (new BaseRepositorio($pdo))->listar(),
            'facciones' => (new FaccionRepositorio($pdo))->listar(),
            'naves' => (new NaveRepositorio($pdo))->listar(),
            'personajes' => (new PersonajeRepositorio($pdo))->listar(),
            'error' => $error
        ], $estado);
    }

    private function actualizar(array $post): void {
        $id = Entrada::id($post['id'] ?? null);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();

        $error = null;
        $datos = $this->validar($pdo, $post, $error);
        if ($datos === null) {
            $this->mostrarEdicion($id, $error, 422);
            return;
        }

        if ((new ExpedicionServicio($pdo))->guardar($datos, $id) === null) {
            Vista::error(404, 'Expedición no encontrada');
            return;
        }

        Sesion::avisar('Expedición actualizada');
        Vista::redirigir('/expediciones.php?id=' . $id);
    }

    private function validar(PDO $pdo, array $post, ?string &$error): ?array {
        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            $error = 'Escribe un nombre correcto';
            return null;
        }

        $fecha = Entrada::fecha($post['fecha_salida'] ?? null);
        if ($fecha === null) {
            $error = 'Escribe una fecha correcta';
            return null;
        }

        $baseId = Entrada::id($post['base_id'] ?? null);
        if ($baseId === null || (new BaseRepositorio($pdo))->buscar($baseId) === null) {
            $error = 'Elige una base correcta';
            return null;
        }

        $faccionId = Entrada::id($post['faccion_id'] ?? null);
        if ($faccionId === null || (new FaccionRepositorio($pdo))->buscar($faccionId) === null) {
            $error = 'Elige una facción correcta';
            return null;
        }

        $naveId = Entrada::id($post['nave_id'] ?? null);
        if ($naveId === null || (new NaveRepositorio($pdo))->buscar($naveId) === null) {
            $error = 'Elige una nave correcta';
            return null;
        }

        $tripulacion = $post['tripulacion'] ?? null;
        if (!is_array($tripulacion) || $tripulacion === []) {
            $error = 'Añade al menos un tripulante';
            return null;
        }

        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $participaciones = [];
        foreach ($tripulacion as $fila) {
            $personajeId = is_array($fila) ? Entrada::id($fila['personaje_id'] ?? null) : null;
            if ($personajeId === null || $personajeRepositorio->buscar($personajeId) === null) {
                $error = 'Elige un personaje correcto en cada tripulante';
                return null;
            }

            if (isset($participaciones[$personajeId])) {
                $error = 'No se puede repetir un personaje en la tripulación';
                return null;
            }

            $cometido = Entrada::texto($fila['cometido'] ?? null);
            if ($cometido === null) {
                $error = 'Escribe un cometido correcto en cada tripulante';
                return null;
            }

            $participaciones[$personajeId] = ['personaje_id' => $personajeId, 'cometido' => $cometido];
        }

        return [
            'nombre' => $nombre,
            'fecha_salida' => $fecha,
            'base_id' => $baseId,
            'faccion_id' => $faccionId,
            'nave_id' => $naveId,
            'participaciones' => $participaciones
        ];
    }
}
