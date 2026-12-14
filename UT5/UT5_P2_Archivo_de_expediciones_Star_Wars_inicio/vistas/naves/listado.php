<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'naves';
require dirname(__DIR__ ) . '/cabecera.php';

?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/naves.php?accion=nueva">Alta de nave</a></p>
    <?php endif; ?>

    <?php if ($datos['naves'] === []): ?>
        <p> No hay datos registrados </p>
    <?php else: ?>
        <ul>
            <?php foreach($datos['naves'] as $nave): ?>
                <li>
                    <a href="/naves.php?id=<?= h($nave['id']) ?>">
                        <?= h($nave['nombre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>