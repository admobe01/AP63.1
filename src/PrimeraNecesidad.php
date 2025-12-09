<?php


class PrimeraNecesidad extends Producto{

    public function getPrecio(){
        return $this -> precio * 1.04;
    }
}


?>