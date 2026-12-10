<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Mi biblioteca</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css"></head>
<body>
    <h1>Mi biblioteca</h1>

    <form action="index.php?accion=logout" method="post">
        <button type="submit">Cerrar sesión</button>
    </form>

    <?php if (!empty($errores)): ?>
        <?php foreach ($errores as $error): ?>
            <p><?= htmlspecialchars($error) ?></p>
        <?php endforeach; ?>
    <?php endif; ?>

    <form action="index.php?accion=anadir" method="post">
        <label for="titulo">Título del libro:</label>
        <input type="text" id="titulo" name="titulo" maxlength="150" required>
        <button type="submit">Añadir libro</button>
    </form>

    <h2>Mis libros</h2>
    <?php if (empty($libros)): ?>
        <p>No tienes libros en tu biblioteca todavía.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($libros as $libro): ?>
                <li>
                    <strong><?= htmlspecialchars($libro['titulo']) ?></strong>
                    — <?= $libro['leido'] ? 'Leído' : 'Pendiente' ?>

                    <form action="index.php?accion=cambiar" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
                        <input type="hidden" name="leido" value="<?= $libro['leido'] ? 0 : 1 ?>">
                        <button type="submit"><?= $libro['leido'] ? 'Marcar pendiente' : 'Marcar leído' ?></button>
                    </form>

                    <form action="index.php?accion=eliminar" method="post" style="display:inline;">
                        <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</body>
</html>
