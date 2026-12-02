<?php

class Entrenamiento {

    private const SEPARADOR = ";";

    private $id;
    private $actividad;
    private $fecha;
    private $duracion;
    private $intensidad;
    private $observaciones;

    public function __construct($id, $actividad, $fecha, $duracion, $intensidad, $observaciones) {
        $this->id = $id;
        $this->actividad = $actividad;
        $this->fecha = $fecha;
        $this->duracion = $duracion;
        $this->intensidad = $intensidad;
        $this->observaciones = $observaciones;
    }

    public function __get($nombre) {
        return $this->$nombre;
    }

    public function __set($nombre, $valor) {
        $this->$nombre = $valor;
    }

    public function __toString() {
        return $this->actividad . " (" . $this->fecha . ")";
    }

    public static function desdeLinea($linea) {
        $datos = explode(self::SEPARADOR, trim($linea));

        return new Entrenamiento(
            $datos[0],
            $datos[1],
            $datos[2],
            $datos[3],
            $datos[4],
            $datos[5]
        );
    }

    public function toLinea() {
        return $this->id . self::SEPARADOR .
               $this->actividad . self::SEPARADOR .
               $this->fecha . self::SEPARADOR .
               $this->duracion . self::SEPARADOR .
               $this->intensidad . self::SEPARADOR .
               $this->observaciones;
    }
}