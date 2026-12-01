<?php

declare(strict_types=1);

namespace App\Controlador;

use App\Model\Usuario;
use App\Service\AuthorizationService;
use App\Service\LibrosService;
use DomainException;

use function App\Soporte\redirigir;
use function App\Soporte\soloMetodos;

final class LibroControlador extends Controlador
{
    public function mostrar(): void
    {
        $metodo = soloMetodos(['GET', 'POST']);
        $this->exigirGestor();

        $error = null;
        if ($metodo === 'POST') {
            $titulo = is_string($_POST['titulo'] ?? null) ? trim($_POST['titulo']) : '';
            try {
                (new LibrosService($this->app['libros']))->registrar($titulo);
                $_SESSION['flash'] = 'Libro añadido';
                redirigir('index.php');
            } catch (DomainException $e) {
                $error = $e->getMessage();
            }
        }
        $this->vista('libros', compact('error'));
    }

    public function eliminar(): void
    {
        soloMetodos(['POST']);
        $this->exigirGestor();

        $entrada = $_POST['id'] ?? null;
        $id = is_string($entrada)
            ? filter_var($entrada, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        if ($id === false) {
            http_response_code(400);
            exit('ID de libro no válido');
        }

        if (!$this->app['libros']->eliminar($id)) {
            http_response_code(404);
            exit('Libro no encontrado');
        }

        $_SESSION['flash'] = 'Libro eliminado';
        redirigir('index.php');
    }

    private function exigirGestor(): Usuario
    {
        $usuario = $this->exigirUsuario();
        if (!(new AuthorizationService())->puedeGestionarLibros($usuario)) {
            http_response_code(403);
            exit('Acceso denegado');
        }
        return $usuario;
    }
}
