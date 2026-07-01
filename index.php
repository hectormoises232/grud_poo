<?php

require_once("Crud.php");
require_once("Articulo.php");

// Instanciar el CRUD
$crud = new Crud();

// Crear un nuevo artículo
$prod = new Articulo(
    1,
    "Monitor Samsung",
    "2026-07-01",
    25,
    75
);

$crud->guardar($prod);

// Mostrar los registros
echo json_encode($crud->mostrarProductos());

echo "<hr>";

// Modificación del artículo
$prod->descripcion = "Monitor Dell";

$crud->actualizar($prod);

// Mostrar los registros
echo json_encode($crud->mostrarProductos());

echo "<hr>";

// Eliminar el artículo
$crud->eliminar(1);

// Mostrar los registros
echo json_encode($crud->mostrarProductos());

?>
