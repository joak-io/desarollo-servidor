<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle del entrenamiento</title>
</head>
<body>

    <header class="cabecera">
        <div class="contenedor">
             <h1>Entrenamientos</h1>
            <p>Detalles del entrenamiento</p>
        </div>
    </header>

    <main class="contenedor principal">

        <h2><?= htmlspecialchars($entrenamiento->actividad) ?></h2>

        <p><strong>Identificador:</strong>
            <?= htmlspecialchars($entrenamiento->id) ?>
        </p>

        <p><strong>Actividad del entrenamiento:</strong>
            <?= htmlspecialchars($entrenamiento->actividad) ?>
        </p>

        <p><strong>Fecha del entrenamiento:</strong>
            <?= htmlspecialchars($entrenamiento->fecha) ?>
        </p>

        <p><strong>Duracion del entrenamiento:</strong>
            <?= htmlspecialchars($entrenamiento->duracion) ?>
        </p>

        <p><strong>Intensidad del entrenamiento:</strong>
            <?= htmlspecialchars($entrenamiento->intensidad) ?>
        </p>

        <p><strong>Observaciones del entrenamiento:</strong>
            <?= htmlspecialchars($entrenamiento->obersvaciones) ?>
        </p>

        <p>
            <a href="<?= BASE_URL ?>/entrenamientos">Volver al listado</a>
            |
            <a href="<?= BASE_URL ?>/">Inicio</a>
        </p>

    </main>

</body>
</html>