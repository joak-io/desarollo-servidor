<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nuevo entrenamiento</title>
</head>

<body>

    <h1>Añadir entrenamiento</h1>

    <form action="/practicaRA5/entrenamientos/guardar" method="POST">

        <p>
            <label for="actividad">Actividad:</label>
            <select name="actividad" id="actividad" required>
                <option value="Carrera">Carrera</option>
                <option value="Natación">Natación</option>
                <option value="Ciclismo">Ciclismo</option>
                <option value="Gimnasio">Gimnasio</option>
            </select>
        </p>

        <p>
            <label for="fecha">Fecha:</label>
            <input type="date" name="fecha" id="fecha" required>
        </p>

        <p>
            <label for="duracion">Duración (minutos):</label>
            <input type="number" name="duracion" id="duracion" min="1" required>
        </p>

        <p>
            <label for="intensidad">Intensidad:</label>
            <select name="intensidad" id="intensidad" required>
                <option value="Baja">Baja</option>
                <option value="Media">Media</option>
                <option value="Alta">Alta</option>
            </select>
        </p>

        <p>
            <label for="observaciones">Observaciones:</label>
            <textarea name="observaciones" id="observaciones"></textarea>
        </p>

        <p>
            <input type="submit" value="Guardar entrenamiento">
        </p>

    </form>

    <p>
        <a href="/practicaRA5/">Volver al inicio</a>
    </p>

</body>
</html>