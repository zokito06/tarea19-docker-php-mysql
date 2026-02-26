<?php
class Usuario
{
    private $id;
    private $dni;
    private $apellidos;
    private $nombre;
    private $email;
    private $password;
    private $rol;

    public function __construct($dni, $apellidos, $nombre, $email, $password)
    {
        $this->id = 0;
        $this->dni = $dni;
        $this->apellidos = $apellidos;
        $this->nombre = $nombre;
        $this->email = $email;
        $this->password = $password;
        $this->rol = 1;
    }

    public function __get($atributo){ return $this->$atributo; }
    public function __set($atributo, $valor){ $this->$atributo = $valor; }
}
?>
