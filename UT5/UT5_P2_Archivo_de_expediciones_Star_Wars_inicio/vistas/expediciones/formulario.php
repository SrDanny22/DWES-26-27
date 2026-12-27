<?php

use function Archivo\Soporte\h;

$seccion = 'expediciones';
$expedicion = $datos['expedicion'] ?? null;
$personajes = $datos['personajes'];
$participaciones = $datos['participaciones'];

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="campos panel" action="/expediciones.php" method="post">

    <?php if ($expedicion !== null): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($expedicion['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la expedición</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($expedicion['nombre'] ?? '') ?>" required>

    <label for="fecha_salida">Fecha de salida</label>
    <input id="fecha_salida" type="date" name="fecha_salida" value="<?= h($expedicion['fecha_salida'] ?? '') ?>" required>

    <label for="base_id">Base</label>
    <select id="base_id" name="base_id" required>
        <option value="">Elige una base</option>
        <?php foreach ($datos['bases'] as $base): ?>
            <option value="<?= h($base['id']) ?>" <?= $base['id'] === ($expedicion['base_id'] ?? null) ? 'selected' : '' ?>>
                <?= h($base['nombre']) ?> (<?= h($base['planeta']) ?>)
            </option>
        <?php endforeach; ?>
    </select>

    <label for="faccion_id">Facción</label>
    <select id="faccion_id" name="faccion_id" required>
        <option value="">Elige una facción</option>
        <?php foreach ($datos['facciones'] as $faccion): ?>
            <option value="<?= h($faccion['id']) ?>" <?= $faccion['id'] === ($expedicion['faccion_id'] ?? null) ? 'selected' : '' ?>>
                <?= h($faccion['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="nave_id">Nave</label>
    <select id="nave_id" name="nave_id" required>
        <option value="">Elige una nave</option>
        <?php foreach ($datos['naves'] as $nave): ?>
            <option value="<?= h($nave['id']) ?>" <?= $nave['id'] === ($expedicion['nave_id'] ?? null) ? 'selected' : '' ?>>
                <?= h($nave['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php require dirname(__DIR__) . '/fragmentos/tripulacion.php'; ?>

    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
