<?php
require_once "ProductoBBDD.php";
require_once "Cabecera.php";
require_once "UsuarioDDBB.php";

mostrarCabecera();
echo "<br><br>";

$conexion = new ProductoDDBB("mysql:host=db;dbname=tienda", "root", "Ciclo2gs");

if (isset($_POST["id_producto"])) {
    $id = $_POST["id_producto"];
    $producto = $conexion->obtenerProducto($id);

    if (!$producto) {
        echo "<p>Producto no encontrado.</p>";
        exit;
    }

    echo "
    <h3>Actualizar producto</h3>
    <form method='POST' action='actualizar.php'>
        <input type='hidden' name='id' value='$producto->id'>
        Nombre: <input type='text' name='nombre' value='$producto->nombre' required><br>
        Marca: <input type='text' name='marca' value='$producto->marca' required><br>
        Modelo: <input type='text' name='modelo' value='$producto->modelo' required><br>
        Precio: <input type='number' name='precio' value='$producto->precio' required><br>
        Stock: <input type='number' name='stock' value='$producto->stock' required><br>
        <input type='submit' name='guardar' value='Guardar cambios'>
    </form>
    ";
} elseif (isset($_POST["guardar"])) {
    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $marca = $_POST["marca"];
    $modelo = $_POST["modelo"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];

    $resultado = $conexion->actualizarProducto($id, $nombre, $marca, $modelo, $precio, $stock);

    if ($resultado) {
        echo "<p>Producto actualizado correctamente.</p>";
        echo "<a href='productos.php'>Volver a productos</a>";
    } else {
        echo "<p style='color:red;'>Error al actualizar el producto.</p>";
    }
} else {
    echo "<p>No se seleccionó ningún producto.</p>";
}
?>
