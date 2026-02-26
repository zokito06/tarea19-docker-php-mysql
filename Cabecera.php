<?php
require_once "UsuarioDDBB.php";
session_start();

function mostrarCabecera() {
    if (!isset($_SESSION["email"])) {
        header("Location: index.php");
        exit;
    }

    $email = $_SESSION["email"];
    $conexion = new UsuarioDDBB("db", "root", "Ciclo2gs", "tienda");

    $usuario = $conexion->getUsuarioPorEmail($email);
    $esAdmin = $conexion->validarAdmin($email);

    if ($esAdmin) {
        echo "Bienvenido ADMIN {$usuario->nombre} | <a href='logout.php'>Cerrar sesión</a>";
    } else {
        echo "Bienvenido {$usuario->nombre} | <a href='logout.php'>Cerrar sesión</a>";
    }

    return $esAdmin;
}
?>