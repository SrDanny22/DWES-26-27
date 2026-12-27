<?php

declare(strict_types=1);

namespace Archivo\Servicio;

use Archivo\Repositorio\ExpedicionRepositorio;
use PDO;
use Throwable;

final class ExpedicionServicio {
    private readonly ExpedicionRepositorio $expedicionRepositorio;

    public function __construct(private readonly PDO $pdo) {
        $this->expedicionRepositorio = new ExpedicionRepositorio($pdo);
    }

    public function guardar(array $datos, ?int $id): ?int {
        $this->pdo->beginTransaction();

        try {
            if ($id === null) {
                $id = $this->expedicionRepositorio->crear($datos);
            } else {
                if ($this->expedicionRepositorio->actualizar($id, $datos) === 0) {
                    $this->pdo->rollBack();
                    return null;
                }
                $this->expedicionRepositorio->borrarParticipaciones($id);
            }

            foreach ($datos['participaciones'] as $participacion) {
                $this->expedicionRepositorio->crearParticipacion($id, $participacion);
            }

            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    public function borrar(int $id): int {
        $this->pdo->beginTransaction();

        try {
            $this->expedicionRepositorio->borrarParticipaciones($id);
            $borrados = $this->expedicionRepositorio->borrar($id);
            $this->pdo->commit();
            return $borrados;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }
}
