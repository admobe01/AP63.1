<?php

class Producto{
    protected $id;
    protected $precio;
    protected $fabricante;

    public function __Construct($id,$precio,$fabricante){

        $this -> id = $id;
        $this -> precio = $precio;
        $this -> fabricante = $fabricante;
    }

    public function setPrecio($precio){
        $this -> precio = $precio;
    }

    public function getPrecio(){

        return $this -> precio * 1.21;
    }

    public function getId(){
        return $this -> id;
    }

    public function getFabricante(){
        return $this -> fabricante
    }

    public function setFabricante($newFab){
        $this->fabricante=$newFab;
    }

}

?>