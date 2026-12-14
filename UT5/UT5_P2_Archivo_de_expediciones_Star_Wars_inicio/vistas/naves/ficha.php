<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'naves';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <p>
        Nave <?= h($datos['nave']['nombre']); ?>
        con ID <?= h($datos['nave']['id']); ?>
    </p>

    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <form action="/naves.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['nave']['id']) ?>">
            <button type="submit">Borrar</button>
        </form>

        <a href="/naves.php?accion=editar&amp;id=<?= h($datos['nave']['id']); ?>">Editar</a>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>