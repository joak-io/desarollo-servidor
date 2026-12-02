<?php

define("BASE_URL", "/catalogo");
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Obtener la ruta solicitada, sin parámetros GET
$ruta = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

// Eliminar la ruta base del proyecto
if ($ruta === BASE_URL) {
    $ruta = "/";
} elseif (strpos($ruta, BASE_URL . "/") === 0) {
    $ruta = substr($ruta, strlen(BASE_URL));
}

// Normalizar la ruta
if ($ruta === "") {
    $ruta = "/";
}

// Cargar el controlador
require_once "controllers/ItemController.php";

$controlador = new ItemController();

switch($ruta){

    //Inicio
    case "/":
        require "views/home.php";
        break;

    case "/items":
        $controlador->listar();
        break;
    
        
    default:
    if(preg_match("#^/item/([0-9]+)$#", $ruta, $coincidencias)){
        $controlador->detalle($coincidencias[1]);
    }else if(preg_match("#^/item/editar([0-9]+)$#", $ruta, $coincidencias)){
        //$controlador->editar($coincidencias[1]);
    }

}