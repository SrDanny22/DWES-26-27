<?php

use function Archivo\Soporte\h;
use Archivo\Seguridad\Sesion;

$seccion = 'expediciones';
require dirname(__DIR__) . '/cabecera.php';

?>

<section class="panel">
    <p>
        Expedición <?= h($datos['expedicion']['nombre']); ?>
        con ID <?= h($datos['expedicion']['id']); ?>
    </p>
    <p>Fecha de salida: <?= h($datos['expedicion']['fecha_salida']) ?></p>
    <p>Base: <?= h($datos['expedicion']['base']) ?> (<?= h($datos['expedicion']['planeta']) ?>)</p>
    <p>Facción: <?= h($datos['expedicion']['faccion']) ?></p>
    <p>Nave: <?= h($datos['expedicion']['nave']) ?></p>

    <h2>Tripulación</h2>
    <ul>
        <?php foreach ($datos['tripulacion'] as $tripulante): ?>
            <li><?= h($tripulante['nombre']) ?>: <?= h($tripulante['cometido']) ?></li>
        <?php endforeach; ?>
    </ul>

    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <form action="/expediciones.php" method="post">
            <input type="hidden" name="accion" value="borrar">
            <input type="hidden" name="id" value="<?= h($datos['expedicion']['id']) ?>">
            <button type="submit">Borrar</button>
        </form>

        <a href="/expediciones.php?accion=editar&amp;id=<?= h($datos['expedicion']['id']); ?>">Editar</a>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>
