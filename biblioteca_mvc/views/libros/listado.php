<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca - Listado de libros</title>
    <link rel="stylesheet" href="/biblioteca_mvc/css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <header>
            <h1>Biblioteca</h1>
            <p>Catálogo de libros disponibles</p>
        </header>
		
        <section>
            <h2>Listado de libros</h2>

            <?php if (count($libros) > 0) { ?>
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
                        <?php foreach ($libros as $libro) { ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$libro->id) ?></td>
                                <td><?= htmlspecialchars($libro->titulo) ?></td>
                                <td><?= htmlspecialchars($libro->autor) ?></td>
                                <td><?= htmlspecialchars((string)$libro->anio) ?></td>
                                <td>
									<a href="<?= BASE_URL ?>/libro/<?= $libro->id ?>">Ver</a>

									<a href="<?= BASE_URL ?>/libro/editar/<?= $libro->id ?>">Editar</a>

									<form action="<?= BASE_URL ?>/libros/eliminar" method="POST" style="display:inline;">
                                        <input type="hidden" name="id" id="id" value="<?= $libro->id ?>">
                                        <button type="submit">Eliminar</button>
                                    </form>
								</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <a href="<?= BASE_URL ?>/">Volver al Menú</a>
            <?php } else { ?>
                <p>No hay libros en la biblioteca.

                |
                <a href="<?= BASE_URL ?>/">Volver al Menú</a>
                </p>

            <?php } ?>
        </section>
    </main>
</body>
</html>
