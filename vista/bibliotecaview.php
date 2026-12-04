<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Mi biblioteca</title>
</head>
<body>
    <h1>Mi biblioteca</h1>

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
</body>
</html>
