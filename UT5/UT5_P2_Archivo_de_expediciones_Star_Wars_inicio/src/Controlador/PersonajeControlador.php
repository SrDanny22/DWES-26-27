<?php

declare(strict_types= 1);

namespace Archivo\Controlador;

use Archivo\Infraestructura\FactoriaPDO;
use Archivo\Seguridad\Acceso;
use Archivo\Soporte\{Vista, Entrada};
use Archivo\Repositorio\PersonajeRepositorio;
use Archivo\Seguridad\Sesion;
use PDOException;

final class PersonajeControlador {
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

            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Alta de personaje',
                'error' => null
            ]);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        if (!isset($consulta['id'])) {
            $nombre = $consulta['nombre'] ?? '';
            $nombre = is_string($nombre) ? trim($nombre) : '';

            Vista::mostrar('personajes/listado', [
                'titulo' => 'Personajes',
                'personajes' => $nombre === '' ? $personajeRepositorio->listar() : $personajeRepositorio->buscarPorNombre($nombre),
                'nombre' => $nombre
            ]);
            return;
        }

        $id = Entrada::id($consulta['id']);
        if ($id === null) {
            Vista::error(400, 'El identificador no es correcto');
            return;
        }

        $personaje = $personajeRepositorio->buscar($id);
        if ($personaje === null) {
            Vista::error(404, 'No hay ningún personaje con ese id');
            return;
        }

        Vista::mostrar('personajes/ficha', [
            'titulo' => $personaje['nombre'],
            'personaje' => $personaje
        ]);
    }

    private function crear(array $post): void {
        if (($post['accion'] ?? null) !== 'crear') {
            Vista::error(400, 'La acción no es válida');
            return;
        }

        $nombre = Entrada::texto($post['nombre'] ?? null);
        if ($nombre === null) {
            Vista::mostrar('personajes/formulario', [
                'titulo' => 'Alta de personaje',
                'error' => 'Escribe un nombre correcto'
            ], 422);
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $id = $personajeRepositorio->crear(['nombre' => $nombre]);
        Sesion::avisar('Personaje creado');
        Vista::redirigir('/personajes.php?id=' . $id);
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
        $personajeRepositorio = new PersonajeRepositorio($pdo);

        try {
            $borrados = $personajeRepositorio->borrar($id);
        } catch (PDOException $e) {
            if ($e->getCode() !== '23503') {
                throw $e;
            }

            Vista::error(409, 'No se puede borrar: el personaje tiene expediciones asociadas');
            return;
        }

        if ($borrados === 0) {
            Vista::error(404, 'No hay ningún personaje con ese id');
            return;
        }

        Sesion::avisar('Personaje borrado');
        Vista::redirigir('/personajes.php');
    }

    private function mostrarEdicion(mixed $id, ?string $error = null, int $estado = 200): void {
        $id = Entrada::id($id);
        if ($id === null) {
            Vista::error(400, 'El identificador debe estar correcto');
            return;
        }

        $pdo = $this->factoria->crear();
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        $personaje = $personajeRepositorio->buscar($id);

        if ($personaje === null) {
            Vista::error(404, 'Personaje no encontrado');
            return;
        }

        Vista::mostrar('personajes/formulario', [
            'titulo' => 'Editar personaje',
            'personaje' => $personaje,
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
        $personajeRepositorio = new PersonajeRepositorio($pdo);
        if ($personajeRepositorio->actualizar($id, $nombre) === 0) {
            Vista::error(404, 'Personaje no encontrado');
            return;
        }

        Sesion::avisar('Personaje actualizado');
        Vista::redirigir('/personajes.php?id=' . $id);
    }
}