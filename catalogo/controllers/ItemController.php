<?php

require_once __DIR__ . "/../models/Items.php";
require_once __DIR__ . "/../models/AccesoItems.php";

class ItemController{

    public function listar(){
        $items = AccesoItems::listar();

        require __DIR__ . "/../views/items/listado.php";
    }

    public function detalle($id){
        $item = AccesoItems::buscarPorId($id);

        if($item !==null){
            require __DIR__ . "/../views/items/detalle.php";
        }
    }


}