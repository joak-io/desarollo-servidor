<?php

require_once __DIR__ . "/../models/Entrenamiento.php";
require_once __DIR__ . "/../models/AccesoEntrenamiento.php";

class EntrenamientoController {

    public function listar() {

        $entrenamientos = AccesoEntrenamiento::obtenerTodos();

        include "views/entrenamientos/listado.php";
    }

    public function nuevo(){
        require __DIR__ . "/../views/entrenamientos/nuevo.php";
    }

    public function guardar(){
        if(!empty(trim($_POST["actividad"])) && 
            !empty(trim($_POST["fecha"])) && 
            !empty(trim($_POST["duracion"])) &&
            !empty(trim($_POST["intensidad"])) &&
            !empty(trim($_POST["observaciones"])) 
            ){

            $actividad = $_POST["actividad"];
            $fecha = $_POST["fecha"];
            $duracion = $_POST["duracion"];
            $intensidad = $_POST["intensidad"];
            $observaciones = $_POST["observaciones"];

            $id = AccesoEntrenamiento::obtenerNuevoId();

            $entrenamientoNuevo = new Entrenamiento($id, $actividad, $fecha, $duracion, $intensidad, $observaciones);

            AccesoEntrenamiento::guardar($entrenamientoNuevo);
            header('Location: ' . BASE_URL . '/entrenamientos' );
            exit;
        }
    }

    public function detalle($id){
    if(isset($_GET["id"])){
        $idEntrenamiento = $_GET["id"];
        if( $idEntrenamiento !== null){
            require __DIR__ . "/../views/entrenamientos/detalle.php";
            }
        }
    }


}