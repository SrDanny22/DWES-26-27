<?php

use function Archivo\Soporte\h;

$seccion = 'bases';
$base = $datos['base'] ?? null;

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="campos panel" action="/bases.php" method="post">

    <?php if ($base !== null): ?>
        <input type="hidden" name="accion" value="editar">
        <input type="hidden" name="id" value="<?= h($base['id']) ?>">
    <?php else: ?>
        <input type="hidden" name="accion" value="crear">
    <?php endif; ?>

    <label for="nombre">Nombre de la base</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" value="<?= h($base['nombre'] ?? '') ?>" required>
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
