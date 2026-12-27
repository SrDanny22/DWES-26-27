<?php

use Archivo\Seguridad\Sesion;

use function Archivo\Soporte\h;

$seccion = 'expediciones';
require dirname(__DIR__ ) . '/cabecera.php';

?>

<section class="panel">
    <?php if (Sesion::rol() === Sesion::GESTOR): ?>
        <p><a class="boton" href="/expediciones.php?accion=nueva">Alta de expedición</a></p>
    <?php endif; ?>

    <form class="filtros" action="/expediciones.php" method="get">
        <label>
            Planeta
            <select name="planeta_id">
                <option value="">Todos los planetas</option>
                <?php foreach ($datos['planetas'] as $planeta): ?>
                    <option value="<?= h($planeta['id']) ?>" <?= $planeta['id'] === $datos['planeta_id'] ? 'selected' : '' ?>>
                        <?= h($planeta['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>
            Facción
            <select name="faccion_id">
                <option value="">Todas las facciones</option>
                <?php foreach ($datos['facciones'] as $faccion): ?>
                    <option value="<?= h($faccion['id']) ?>" <?= $faccion['id'] === $datos['faccion_id'] ? 'selected' : '' ?>>
                        <?= h($faccion['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <?php if ($datos['expediciones'] === []): ?>
        <p> No hay datos registrados </p>
    <?php else: ?>
        <ul>
            <?php foreach($datos['expediciones'] as $expedicion): ?>
                <li>
                    <a href="/expediciones.php?id=<?= h($expedicion['id']) ?>">
                        <?= h($expedicion['nombre']) ?>
                    </a>
                    <p>
                        <?= h($expedicion['fecha_salida']) ?> ·
                        <?= h($expedicion['base']) ?> (<?= h($expedicion['planeta']) ?>) ·
                        <?= h($expedicion['faccion']) ?> ·
                        <?= h($expedicion['nave']) ?>
                    </p>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>

<?php require dirname(__DIR__) . '/pie.php'; ?>