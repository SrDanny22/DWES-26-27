<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'personajes';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <p>
        Personaje <?= h($datos['personaje']['nombre']); ?>
        con ID <?= h($datos['personaje']['id']); ?>
    </p>

    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <form action="/personajes.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['personaje']['id']) ?>">
            <button type="submit">Borrar</button>
        </form>

        <a href="/personajes.php?accion=editar&amp;id=<?= h($datos['personaje']['id']); ?>">Editar</a>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>