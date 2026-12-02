<?php

class Item{
    private const SEPARADOR=";";

    private $id;
    private $titulo;
    private $tipo;
    private $autores;
    private $anio;

    public function __construct($id, $titulo = null, $tipo = null, $autores= null, $anio = null) {

        // Si solo recibe un parámetro, se interpreta como una línea del fichero
        if ($titulo === null) {

            $datos = explode(self::SEPARADOR, trim($id));

            $this->id = $datos[0];
            $this->titulo = $datos[1];
            $this->tipo = $datos[2];
            $this->autores = $datos[3];
            $this->anio = $datos[4];

        } else {

            // Si recibe cuatro parámetros, se asignan directamente
            $this->id = $id;
            $this->titulo = $titulo;
            $this->tipo = $tipo;
            $this->autores = $autores;
            $this->anio = $anio;
        }
    }

    public function __get($propiedad) {
        return $this->$propiedad;
    }

    public function __set($propiedad, $valor) {
        $this->$propiedad=$valor;
    }

    public function __toString() {
        return $this->titulo . " (" . $this->anio . ")";
    }

    public function cadenaFichero(){
        return $this->id . self::SEPARADOR .
        $this->titulo . self::SEPARADOR .
        $this->tipo . self::SEPARADOR .
        $this->autores . self::SEPARADOR .
        $this->anio;
    }
}