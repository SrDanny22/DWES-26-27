<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'bases';
require dirname(__DIR__ ) . '/cabecera.php';

?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/bases.php?accion=nueva">Alta de base</a></p>
    <?php endif; ?>

    <?php if ($datos['bases'] === []): ?>
        <p> No hay datos registrados </p>
    <?php else: ?>
        <ul>
            <?php foreach($datos['bases'] as $base): ?>
                <li>
                    <a href="/bases.php?id=<?= h($base['id']) ?>">
                        <?= h($base['nombre']) ?>
                    </a>
                    (<?= h($base['planeta']) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>