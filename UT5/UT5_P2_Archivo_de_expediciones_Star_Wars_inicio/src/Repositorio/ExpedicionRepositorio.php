<?php

declare(strict_types=1);
namespace Archivo\Repositorio;
use PDO;

final class ExpedicionRepositorio {
    public function __construct(private readonly PDO $pdo) {}

    public function listar(?int $planetaId = null, ?int $faccionId = null): array {
        $condiciones = [];
        $parametros = [];

        if ($planetaId !== null) {
            $condiciones[] = 'b.planeta_id = :planeta_id';
            $parametros['planeta_id'] = $planetaId;
        }

        if ($faccionId !== null) {
            $condiciones[] = 'e.faccion_id = :faccion_id';
            $parametros['faccion_id'] = $faccionId;
        }

        $where = $condiciones === [] ? '' : 'WHERE ' . implode(' AND ', $condiciones);

        $consulta = $this->pdo->prepare(
            "SELECT e.id, e.nombre, e.fecha_salida, e.base_id, e.faccion_id, e.nave_id, b.nombre AS base, p.nombre AS planeta, f.nombre AS faccion, n.nombre AS nave
             FROM expediciones e
             JOIN bases b ON b.id = e.base_id
             JOIN planetas p ON p.id = b.planeta_id
             JOIN facciones f ON f.id = e.faccion_id
             JOIN naves n ON n.id = e.nave_id
             $where
             ORDER BY e.fecha_salida, e.id
            ");
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    public function buscar(int $id): ?array {
        $consulta = $this->pdo->prepare(
            'SELECT e.id, e.nombre, e.fecha_salida, e.base_id, e.faccion_id, e.nave_id, b.nombre AS base, p.nombre AS planeta, f.nombre AS faccion, n.nombre AS nave
            FROM expediciones e
            JOIN bases b ON b.id = e.base_id
            JOIN planetas p ON p.id = b.planeta_id
            JOIN facciones f ON f.id = e.faccion_id
            JOIN naves n ON n.id = e.nave_id
            WHERE e.id = :id');
        $consulta->execute(['id' => $id]);
        $expedicion = $consulta->fetch();
        return $expedicion === false ? null : $expedicion;
    }

    public function listarTripulacion(int $id): array {
        $consulta = $this->pdo->prepare(
            'SELECT pa.personaje_id, pe.nombre, pa.cometido
             FROM participaciones pa
             JOIN personajes pe ON pe.id = pa.personaje_id
             WHERE pa.expedicion_id = :id
             ORDER BY pe.nombre, pe.id');
        $consulta->execute(['id' => $id]);
        return $consulta->fetchAll();
    }

    public function crear(array $datos): int {
        $consulta = $this->pdo->prepare(
            'INSERT INTO expediciones (nombre, fecha_salida, base_id, faccion_id, nave_id)
             VALUES (:nombre, :fecha_salida, :base_id, :faccion_id, :nave_id) RETURNING id');
        $consulta->execute([
            'nombre' => $datos['nombre'],
            'fecha_salida' => $datos['fecha_salida'],
            'base_id' => $datos['base_id'],
            'faccion_id' => $datos['faccion_id'],
            'nave_id' => $datos['nave_id'],
            ]);
        return (int) $consulta->fetchColumn();
    }

    public function actualizar(int $id, array $datos): int {
        $consulta = $this->pdo->prepare(
            'UPDATE expediciones
             SET nombre = :nombre, fecha_salida = :fecha_salida, base_id = :base_id, faccion_id = :faccion_id, nave_id = :nave_id
             WHERE id = :id');
        $consulta->execute([
            'nombre' => $datos['nombre'],
            'fecha_salida' => $datos['fecha_salida'],
            'base_id' => $datos['base_id'],
            'faccion_id' => $datos['faccion_id'],
            'nave_id' => $datos['nave_id'],
            'id' => $id,
            ]);
        return $consulta->rowCount();
    }

    public function borrar(int $id): int {
        $consulta = $this->pdo->prepare('DELETE FROM expediciones WHERE id = :id');
        $consulta->execute(['id' => $id]);
        return $consulta->rowCount();
    }

    public function crearParticipacion(int $expedicionId, array $participacion): void {
        $consulta = $this->pdo->prepare(
            'INSERT INTO participaciones (expedicion_id, personaje_id, cometido)
             VALUES (:expedicion_id, :personaje_id, :cometido)');
        $consulta->execute([
            'expedicion_id' => $expedicionId,
            'personaje_id' => $participacion['personaje_id'],
            'cometido' => $participacion['cometido'],
            ]);
    }

    public function borrarParticipaciones(int $expedicionId): void {
        $consulta = $this->pdo->prepare('DELETE FROM participaciones WHERE expedicion_id = :expedicion_id');
        $consulta->execute(['expedicion_id' => $expedicionId]);
    }
}
