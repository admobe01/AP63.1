<?php

class CentroComercial{

    protected $comida[];

    public function agregar($prod){

        $this->comida[] = $prod;
    }

    public function listar(){
        return $this -> prod;
    }

    public function searchId($ids){

        foreach $this -> comida as $producto{
            if($producto->getId() == $ids){
                return $producto;
            }

        }
    }

    public function actualizar($id, $precio, $fabricante){

        foreach($this -> comida as $datos){
            if($datos->getId() == $id){
                $datos -> setPrecio($precio);
                $datos -> setFabricante($fabricante);
            }

        }
    }

    public function eliminar($id){
        foreach($this -> comida as $i => $datos){
            if($datos->getId() == $id){
                 unset($this->comida[$i]);
                 $this -> comida = array_values($comida);
                 return true;
            }
        }
        return false;
    }
}

?>