<?php
require_once "Producto.php";
require_once "ProductoBBDD.php";
require_once "Cabecera.php";
require_once "UsuarioDDBB.php";

mostrarCabecera();
echo "<br><br>";

$conexion = new ProductoDDBB();
$tabla = $conexion->getProductos();

$email = $_SESSION["email"];

$conexionUsuario = new UsuarioDDBB(
    "db",
    "root",
    "Ciclo2gs",
    "tienda"
);

$esAdmin = $conexionUsuario->validarAdmin($email);

$conexion->mostrarTabla($tabla, "Productos", $esAdmin);

if ($esAdmin && isset($_POST["eliminar"]) && $_POST["eliminar"] == "eliminar") {
    $idProducto = $_POST["id_producto"];
    $consulta = $conexion->getConexion()
        ->prepare("DELETE FROM productos WHERE id = ?");
    $consulta->bindParam(1, $idProducto);
    $consulta->execute();

    header("Location: productos.php");
    exit;
}

if ($esAdmin) {
    echo "<br><a href='añadir.php'>Añadir nuevo producto</a>";
}
?>