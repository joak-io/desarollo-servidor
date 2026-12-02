<?php

require_once __DIR__ . "/Items.php";

class AccesoItems{

    private const FICHERO = __DIR__ . "/../data/Items.txt";

    public static function listar(){
        $items=[];

        $lineas = file(self::FICHERO, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lineas as $linea){
            $items[] = new Item($linea);
        }
        return $items;
    }

    public static function buscarPorId($id){
        $items = self::listar();
        foreach($items as $item){
            if($item->id === $id){
                return $item;
            }
        }
        return $item;
    }

}