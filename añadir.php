<?php
require_once "ProductoBBDD.php";
require_once "Cabecera.php";
require_once "UsuarioDDBB.php";

mostrarCabecera();
echo "<br><br>";

$email = $_SESSION["email"];
$conexionUsuario = new UsuarioDDBB("db", "root", "Ciclo2gs", "tienda");
$esAdmin = $conexionUsuario->validarAdmin($email);

if (!$esAdmin) {
    echo "<p style='color:red;'>No tienes permiso para acceder a esta página.</p>";
    exit;
}

$conexion = new ProductoDDBB("mysql:host=db;dbname=tienda", "root", "Ciclo2gs");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST["nombre"];
    $marca = $_POST["marca"];
    $modelo = $_POST["modelo"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $conexion->insertarProducto($nombre, $marca, $modelo, $precio, $stock);
    echo "<p>Producto añadido correctamente.</p>";
    echo "<a href='productos.php'>Volver a productos</a>";
    exit;
}
?>

<h3>Añadir nuevo producto</h3>
<form method="POST" action="añadir.php">
    Nombre: <input type="text" name="nombre" required><br>
    Marca: <input type="text" name="marca" required><br>
    Modelo: <input type="text" name="modelo" required><br>
    Precio: <input type="number" name="precio" required><br>
    Stock: <input type="number" name="stock" required><br>
    <input type="submit" value="Añadir producto">
</form>
<br>
<a href="productos.php">Volver a productos<a>
