<?php

require_once __DIR__ . "/Entrenamiento.php";

class AccesoEntrenamiento {

    private const FICHERO = __DIR__ . "/../data/entrenamientos.txt";

    public static function obtenerTodos() {

        $entrenamientos = [];

        if (file_exists(self::FICHERO)) {
            $lineas = file(
                self::FICHERO,
                FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES
            );

            foreach ($lineas as $linea) {
                $entrenamientos[] = Entrenamiento::desdeLinea($linea);
            }
        }

        return $entrenamientos;
    }

    public static function obtenerNuevoId() {

        $entrenamientos = self::obtenerTodos();
        $mayorId = 0;

        foreach ($entrenamientos as $entrenamiento) {
            if ($entrenamiento->id > $mayorId) {
                $mayorId = $entrenamiento->id;
            }
        }

        return $mayorId + 1;
    }

    public static function guardar($entrenamiento) {

        $fichero = fopen(self::FICHERO, "a");

        if ($fichero !== false) {
            fwrite($fichero, $entrenamiento->toLinea() . PHP_EOL);
            fclose($fichero);
        }
    }

    public static function obtenerPorId($id) {

        $entrenamientos = self::obtenerTodos();

        foreach ($entrenamientos as $entrenamiento) {
            if ($entrenamiento->id == $id) {
                return $entrenamiento;
            }
        }

        return null;
    }
}