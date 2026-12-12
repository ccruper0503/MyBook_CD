<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Iniciar sesión</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>📚 MyBook</strong></li>
            </ul>
        </nav>
    </header>

    <main class="container" style="max-width: 480px;">
        <article>
            <header>
                <h1>Iniciar sesión</h1>
                <p>Accede a tus libros personales.</p>
            </header>

            <?php if ($controladoruser->getError()) { ?>
                <p role="alert"><mark><?php echo $controladoruser->getError(); ?></mark></p>
            <?php } ?>

            <form method="post" action="index.php?accion=login" novalidate>
                <label for="email">Correo electrónico</label>
                <input type="email" id="email" name="email" placeholder="nombre@ejemplo.test"
                       maxlength="150" required>

                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password"
                       placeholder="Introduce tu contraseña" required>

                <button type="submit">Entrar</button>
            </form>

            <footer>
                ¿No tienes cuenta? <a href="index.php?accion=registro">Regístrate aquí</a>
            </footer>
        </article>
    </main>
</body>
</html>
