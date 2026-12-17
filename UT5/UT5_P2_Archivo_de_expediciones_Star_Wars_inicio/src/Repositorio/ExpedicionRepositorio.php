<?php

declare(strict_types=1);
namespace Archivo\Repositorio;
use PDO;

final class ExpedicionRepositorio {
    public function __construct(private readonly PDO $pdo) {}

    public function listar(): array {
        $consulta = $this->pdo->query(
            'SELECT e.id, e.nombre, e.fecha_salida, e.base_id, e.faccion_id, e.nave_id, b.nombre AS base, p.nombre AS planeta, f.nombre AS faccion, n.nombre AS nave
             FROM expediciones e
             JOIN bases b ON b.id = e.base_id
             JOIN planetas p ON p.id = b.planeta_id
             JOIN facciones f ON f.id = e.faccion_id
             JOIN naves n ON n.id = e.nave_id
             ORDER BY e.fecha_salida, e.id
            ');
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

}