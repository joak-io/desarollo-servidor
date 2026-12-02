<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Listado de items</title>

</head>
<body>
    <main class="contenedor">
        <header>
            <h1>Biblioteca</h1>
            <p>Catálogo de items disponibles</p>
        </header>
		
        <section>
            <h2>Listado de libros</h2>

            <?php if (count($items) > 0) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Título</th>
                            <th>Autor</th>
                            <th>Año</th>
                            <th>Operaciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $item) { ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$item->id) ?></td>
                                <td><?= htmlspecialchars($item->titulo) ?></td>
                                <td><?= htmlspecialchars($item->tipo) ?></td>
                                <td><?= htmlspecialchars((string)$item->anio) ?></td>
                                <td>
									<a href="<?= BASE_URL ?>/libro/<?= $item->id ?>">Ver</a>

									<a href="<?= BASE_URL ?>/libro/editar/<?= $item->id ?>">Editar</a>

									<form action="<?= BASE_URL ?>/libros/eliminar" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" id="id" value="<?= $item->id ?>">
                                        <button type="submit">Eliminar</button>
                                    </form>
								</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a href="<?= BASE_URL ?>/">Volver al Menú</a>
            <?php } else { ?>
                <p>No hay items en la biblioteca.

                |
                <a href="<?= BASE_URL ?>/">Volver al Menú</a>
                </p>

            <?php } ?>
        </section>
    </main>
</body>
</html>
