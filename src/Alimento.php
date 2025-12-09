<?php

class Alimento extends Producto{

    public function getPrecio(){
        return $this -> precio * 1.10;
    }
}

?>