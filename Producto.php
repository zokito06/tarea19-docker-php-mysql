<?php

class Producto
{
    private $id;
    private $nombre;
    private $marca;
    private $modelo;
    private $precio;
    private $stock;

    public function __construct($id, $nombre, $marca, $modelo, $precio, $stock)
    {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->marca = $marca;
        $this->modelo = $modelo;
        $this->precio = $precio;
        $this->stock = $stock;
    }

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo, $valor){
        $this->$atributo = $valor;
    }
}