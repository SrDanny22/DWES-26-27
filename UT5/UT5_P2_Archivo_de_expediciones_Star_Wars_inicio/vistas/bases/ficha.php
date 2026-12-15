<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'bases';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <p>
        Base <?= h($datos['base']['nombre']); ?>
        con ID <?= h($datos['base']['id']); ?>
    </p>
    <p>Planeta: <?= h($datos['base']['planeta']) ?></p>

    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <form action="/bases.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['base']['id']) ?>">
            <button type="submit">Borrar</button>
        </form>

        <a href="/bases.php?accion=editar&amp;id=<?= h($datos['base']['id']); ?>">Editar</a>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>