<?php

class Conexion{

    protected $host = "localhost";
    protected $user = "root";
    protected $pass = "plazamundoavion";
    protected $db = "generaldb";

    protected $conn;

    public function conexion(){

        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->db
        );

        if($this->conn->connect_error){
            die("Error de conexión: ".$this->conn->connect_error);
        }

        return $this->conn;
    }

    public function cerrar(){

        if($this->conn){
            $this->conn->close();
        }

    }

}

?>

