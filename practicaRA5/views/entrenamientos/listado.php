<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrenamientos - Listado de entrenamientos</title>
</head>
<body>
    <main class="contenedor">
        <header>
            <h1>Entrenamientos</h1>
        </header>
		
        <section>
            <h2>Listado de entrenamientos</h2>

            <?php if (count($entrenamientos) > 0) { ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Actividad</th>
                            <th>Fecha</th>
                            <th>Duracion</th>
                            <th>Intensidad</th>
                            <th>Observaciones</th>
                            <th>Detalles</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entrenamientos as $entrenamiento) { ?>
                            <tr>
                                <td><?= htmlspecialchars((string)$entrenamiento->id) ?></td>
                                <td><?= htmlspecialchars($entrenamiento->actividad) ?></td>
                                <td><?= htmlspecialchars((string)$entrenamiento->fecha) ?></td>
                                <td><?= htmlspecialchars((string)$entrenamiento->duracion) . " minutos" ?></td>
                                <td><?= htmlspecialchars($entrenamiento->intensidad)  ?></td>
                                <td><?= htmlspecialchars($entrenamiento->observaciones) ?></td>
                                <td>
									<a href="<?= BASE_URL ?>/entrenamientos/<?=$entrenamiento->id?>">Ver detalles</a>
								</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } else { ?>
                <p>No hay entrenamientos disponibles.</p>
            <?php } ?>
            <a href="<?= BASE_URL ?>/entrenamientos/nuevo">Añadir un entrenamiento</a>
        </section>
    </main>
</body>
</html>
