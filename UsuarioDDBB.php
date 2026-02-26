<?php

class UsuarioDDBB {
    private $conexion;

    public function __construct($host, $user, $pass, $bd) {
        $this->conexion = new mysqli($host, $user, $pass, $bd);
        if ($this->conexion->connect_error) {
            die("Error de conexión");
        }
    }

    public function validarUsuario($email, $password) {
        $stmt = $this->conexion->prepare(
            "SELECT password FROM usuarios WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 0) {
            return false;
        }

        $fila = $resultado->fetch_assoc();
        return password_verify($password, $fila["password"]);
    }

    public function validarAdmin($email) {
        $stmt = $this->conexion->prepare(
            "SELECT rol FROM usuarios WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 0) {
            return false;
        }

        $fila = $resultado->fetch_assoc();
        return $fila["rol"] == 1;
    }

    public function getUsuarios() {
        return $this->conexion->query("SELECT * FROM usuarios");
    }

    public function getUsuarioPorEmail($email) {
        $stmt = $this->conexion->prepare(
            "SELECT * FROM usuarios WHERE email = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_object();
    }
}