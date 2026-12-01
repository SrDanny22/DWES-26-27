<?php use function App\Soporte\e; ?>
<h2>Añadir libro</h2>

<?php if ($error !== null): ?>
    <p><?= e($error) ?></p>
<?php endif; ?>

<form method="post">
    <label for="titulo">Título</label>
    <input id="titulo" name="titulo" maxlength="300" required>
    <button>Añadir libro</button>
</form>
