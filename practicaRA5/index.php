<?php

define ("BASE_URL", "/practicaRA5");


$ruta = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

if ($ruta === BASE_URL) {
    $ruta = "/";
} elseif (strpos($ruta, BASE_URL . "/") === 0) {
    $ruta = substr($ruta, strlen(BASE_URL));
}

if ($ruta === "") {
    $ruta = "/";
}

require_once "controllers/EntrenamientoController.php";

$controlador = new EntrenamientoController();

$ruta = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

switch ($ruta) {

    case "/practicaRA5/":
        include "views/home.php";
        break;

    case "/practicaRA5/entrenamientos":
        $controlador->listar();
        break;

    case "/practicaRA5/entrenamientos/nuevo":
        $controlador->nuevo();
        break;

    case "/practicaRA5/entrenamientos/guardar";
        $controlador->guardar();
        break;

    default:
    if(preg_match("#^/practicaRA5/entrenamientos/([0-9]+)$#", $ruta, $coincidencias)){
        $controlador->detalle($coincidencias[1]);    
    }else{
        http_response_code(404);
        echo "Página no encontrada";
    }
}