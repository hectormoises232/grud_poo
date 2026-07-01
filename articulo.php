<?php

class Articulo{

    public $id;
    public $descripcion;
    public $fecha_adquisicion;
    public $cantidad;
    public $precio;
    public $total;

    public function __construct($id,$descripcion,$fecha,$cantidad,$precio){

        $this->id = $id;
        $this->descripcion = $descripcion;
        $this->fecha_adquisicion = $fecha;
        $this->cantidad = $cantidad;
        $this->precio = $precio;

        $this->calcularTotal();

    }

    public function calcularTotal(){

        $this->total = $this->cantidad * $this->precio;

    }

}

?>

