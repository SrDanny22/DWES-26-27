<?php

use function Archivo\Soporte\h;

$seccion = 'planetas';

require dirname(__DIR__) . '/cabecera.php';

?>

<?php if ($datos['error'] !== null): ?>
    <p class="error"><?= h($datos['error']) ?></p>
<?php endif; ?>

<form class="campos panel" action="/planetas.php" method="post">
    <input type="hidden" name="accion" value="crear">
    <label for="nombre">Nombre del planeta</label>
    <input id="nombre" type="text" name="nombre" maxlength="80" required>
    <button type="submit">Guardar</button>
</form>

<?php require dirname(__DIR__) . '/pie.php'; ?>
