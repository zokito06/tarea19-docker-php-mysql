<?php
require_once "Producto.php";

class ProductoDDBB {
    private $conexion;

    public function __construct() {
        $this->conexion = new PDO(
            "mysql:host=db;dbname=tienda;charset=utf8",
            "root",
            "Ciclo2gs"
        );
        $this->conexion->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    public function getConexion() {
        return $this->conexion;
    }

    public function getProductos() {
        $sql = "SELECT * FROM productos";
        $resultado = $this->conexion->query($sql);
        return $resultado->fetchAll(PDO::FETCH_OBJ);
    }

    public function mostrarTabla($tabla, $titulo, $esAdmin) {
        if (!$tabla) {
            echo "<p>No hay productos disponibles.</p>";
            return;
        }

        echo "<table border='1' title='$titulo'>";
        echo "<caption>$titulo</caption>";
        echo "<tr>";
        foreach ($tabla[0] as $nombreCampo => $valor) {
            echo "<th>$nombreCampo</th>";
        }
        if ($esAdmin) echo "<th>Acción</th>";
        echo "</tr>";

        foreach ($tabla as $producto) {
            echo "<tr>";
            foreach ($producto as $valor) {
                echo "<td>$valor</td>";
            }

            if ($esAdmin) {
                echo "<td style='display:flex; gap:5px;'>
                    <form method='POST' action='productos.php' style='margin:0;'>
                        <input type='hidden' name='id_producto' value='$producto->id'>
                        <input type='hidden' name='eliminar' value='eliminar'>
                        <input type='submit' value='Eliminar'>
                    </form>
                    <form method='POST' action='actualizar.php' style='margin:0;'>
                        <input type='hidden' name='id_producto' value='$producto->id'>
                        <input type='submit' value='Actualizar'>
                    </form>
                </td>";
            }

            echo "</tr>";
        }

        echo "</table>";
    }

    public function insertarProducto($nombre, $marca, $modelo, $precio, $stock) {
        $sql = "INSERT INTO productos (nombre, marca, modelo, precio, stock)
                VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conexion->prepare($sql);
        $stmt->execute([$nombre, $marca, $modelo, $precio, $stock]);
    }

    public function obtenerProducto($id) {
        $stmt = $this->conexion->prepare(
            "SELECT * FROM productos WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function actualizarProducto($id, $nombre, $marca, $modelo, $precio, $stock) {
        $sql = "UPDATE productos
                SET nombre=?, marca=?, modelo=?, precio=?, stock=?
                WHERE id=?";
        $stmt = $this->conexion->prepare($sql);
        return $stmt->execute([
            $nombre,
            $marca,
            $modelo,
            $precio,
            $stock,
            $id
        ]);
    }
}
?>