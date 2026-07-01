<?php

require_once "Conexion.php";
require_once "Articulo.php";

class Crud extends Conexion{

    public function __construct(){

        $this->conexion();

    }

    public function guardar(Articulo $producto){

        $sql = "INSERT INTO articulo
        (idproducto,descripcion,fecha_adquisicion,cantidad,precio,total)
        VALUES(
        '$producto->id',
        '$producto->descripcion',
        '$producto->fecha_adquisicion',
        '$producto->cantidad',
        '$producto->precio',
        '$producto->total'
        )";

        return $this->conn->query($sql);

    }

    public function actualizar(Articulo $producto){

        $producto->calcularTotal();

        $sql = "UPDATE articulo SET

        descripcion='$producto->descripcion',
        fecha_adquisicion='$producto->fecha_adquisicion',
        cantidad='$producto->cantidad',
        precio='$producto->precio',
        total='$producto->total'

        WHERE idproducto='$producto->id'";

        return $this->conn->query($sql);

    }

    public function eliminar($id){

        $sql = "DELETE FROM articulo WHERE idproducto='$id'";

        return $this->conn->query($sql);

    }

    public function mostrarProductos(){

        $sql = "SELECT * FROM articulo";

        $resultado = $this->conn->query($sql);

        $datos = [];

        while($fila = $resultado->fetch_assoc()){

            $datos[] = $fila;

        }

        return $datos;

    }

    public function obtenerProdxId($id){

        $sql = "SELECT * FROM articulo WHERE idproducto='$id'";

        $resultado = $this->conn->query($sql);

        return $resultado->fetch_assoc();

    }

}

?>
