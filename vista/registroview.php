<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Registro</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>📚 MyBook</strong></li>
            </ul>
            <ul>
                <li><a href="index.php">Volver al login</a></li>
            </ul>
        </nav>
    </header>

    <main class="container" style="max-width: 480px;">
        <article>
            <header>
                <h1>Crear cuenta</h1>
                <p>Regístrate para guardar tu biblioteca personal.</p>
            </header>

            <?php if ($controladoruser->getError()) { ?>
                <p role="alert"><mark><?php echo $controladoruser->getError(); ?></mark></p>
            <?php } ?>

            <form method="post" action="index.php">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" placeholder="Tu nombre"
                       maxlength="100" required
                       value="<?php echo htmlspecialchars($controladoruser->getNombre()); ?>">

                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="nombre@ejemplo.test"
                       maxlength="150" required
                       value="<?php echo htmlspecialchars($controladoruser->getEmail()); ?>">

                <label for="password">Contraseña (mínimo 8 caracteres)</label>
                <input type="password" id="password" name="password"
                       placeholder="Introduce tu contraseña" minlength="8" required>

                <label for="confirmacion">Repetir contraseña</label>
                <input type="password" id="confirmacion" name="confirmacion"
                       placeholder="Repite la contraseña" minlength="8" required>

                <button type="submit" name="registrar">Registrarme</button>
            </form>

            <footer>
                ¿Ya estás registrado? <a href="index.php">Inicia sesión</a>
            </footer>
        </article>
    </main>
</body>
</html>
