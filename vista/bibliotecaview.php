<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MyBook - Mi biblioteca</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        .estado {
            display: inline-block;
            padding: 0.2rem 0.8rem;
            border-radius: 1rem;
            font-size: 0.85rem;
            font-weight: 600;
        }
        .estado-pendiente {
            background-color: #fff3db;
            color: #8a5c0a;
        }
        .estado-leido {
            background-color: #e5f4eb;
            color: #18724a;
        }
        .numero {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }
        .numero-leidos {
            color: #18724a;
        }
        .boton-eliminar {
            color: #a52c34;
            border-color: #dba5a8;
        }
    </style>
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
                        <button type="submit" class="outline">Cerrar sesión</button>
                    </form>
                </li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <h1>Hola, <?= htmlspecialchars($_SESSION['usuario_nombre']) ?></h1>
        <p>Tu biblioteca personal</p>

        <?php if (!empty($errores)) { ?>
            <?php foreach ($errores as $error) { ?>
                <p role="alert"><mark><?= htmlspecialchars($error) ?></mark></p>
            <?php } ?>
        <?php } ?>

        <div class="grid">
            <article>
                <small>Total</small>
                <p class="numero"><?= (int)($estadisticas['total'] ?? 0) ?></p>
            </article>
            <article>
                <small>Leídos</small>
                <p class="numero numero-leidos"><?= (int)($estadisticas['leidos'] ?? 0) ?></p>
            </article>
            <article>
                <small>Pendientes</small>
                <p class="numero"><?= (int)($estadisticas['pendientes'] ?? 0) ?></p>
            </article>
            <article>
                <small>Progreso</small>
                <p class="numero"><?= (int)($estadisticas['porcentaje'] ?? 0) ?>%</p>
                <progress value="<?= (int)($estadisticas['porcentaje'] ?? 0) ?>" max="100"></progress>
            </article>
        </div>

        <article>
            <h2>Añadir libro</h2>
            <form action="index.php?accion=añadir" method="post" novalidate>
                <label for="titulo">Título</label>
                <fieldset role="group">
                    <input type="text" id="titulo" name="titulo" placeholder="Ej. La sombra del viento" maxlength="150" required>
                    <button type="submit">Añadir</button>
                </fieldset>
            </form>
        </article>

        <article>
            <h2>Mis libros</h2>

            <?php if (empty($libros)) { ?>
                <p>Todavía no tienes libros.</p>
            <?php } else { ?>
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
                            <?php foreach ($libros as $libro) { ?>
                                <tr>
                                    <td><?= htmlspecialchars($libro['titulo']) ?></td>
                                    <td>
                                        <?php if ($libro['leido']) { ?>
                                            <span class="estado estado-leido">Leído</span>
                                        <?php } else { ?>
                                            <span class="estado estado-pendiente">Pendiente</span>
                                        <?php } ?>
                                    </td>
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
                                            <button type="submit" class="outline boton-eliminar">Eliminar</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            <?php } ?>
        </article>
    </main>
</body>
</html>
