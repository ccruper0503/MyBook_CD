<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Mi biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>
<body>
    <header class="container">
        <nav>
            <ul>
                <li><strong>📚 MyBook</strong></li>
            </ul>
            <ul>
                <li>
                    <form action="index.php?accion=logout" method="post">
                        <button type="submit" class="secondary">Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <article>
            <header>
                <h1>Mi biblioteca</h1>
                <p>Añade libros y marca cuáles has leído.</p>
            </header>

            <?php if (!empty($errores)): ?>
                <?php foreach ($errores as $error): ?>
                    <p role="alert"><mark><?= htmlspecialchars($error) ?></mark></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <form action="index.php?accion=añadir" method="post">
                <label for="titulo">Título del libro</label>
                <fieldset role="group">
                    <input type="text" id="titulo" name="titulo" placeholder="Escribe el título" maxlength="150" required>
                    <button type="submit">Añadir libro</button>
                </fieldset>
            </form>
        </article>

        <article>
            <header>
                <h2>Estadísticas de lectura</h2>
            </header>
            <div class="grid">
                <div>
                    <small>Total</small>
                    <p><strong><?= (int)($estadisticas['total'] ?? 0) ?></strong></p>
                </div>
                <div>
                    <small>Leídos</small>
                    <p><strong><?= (int)($estadisticas['leidos'] ?? 0) ?></strong></p>
                </div>
                <div>
                    <small>Pendientes</small>
                    <p><strong><?= (int)($estadisticas['pendientes'] ?? 0) ?></strong></p>
                </div>
                <div>
                    <small>Porcentaje leído</small>
                    <p><strong><?= ($estadisticas['porcentaje'] ?? 0) ?>%</strong></p>
                </div>
            </div>
        </article>

        <article>
            <header>
                <h2>Mis libros</h2>
            </header>

            <?php if (empty($libros)): ?>
                <p>No tienes libros en tu biblioteca todavía.</p>
            <?php else: ?>
                <div class="overflow-auto">
                    <table>
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Estado</th>
                                <th colspan="2">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($libros as $libro): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($libro['titulo']) ?></strong></td>
                                    <td><?= $libro['leido'] ? 'Leído' : 'Pendiente' ?></td>
                                    <td>
                                        <form action="index.php?accion=cambiar" method="post">
                                            <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
                                            <input type="hidden" name="leido" value="<?= $libro['leido'] ? 0 : 1 ?>">
                                            <button type="submit" class="outline"><?= $libro['leido'] ? 'Marcar pendiente' : 'Marcar leído' ?></button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="index.php?accion=eliminar" method="post">
                                            <input type="hidden" name="id" value="<?= (int)$libro['id'] ?>">
                                            <button type="submit" class="secondary outline">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </article>
    </main>
</body>
</html>
