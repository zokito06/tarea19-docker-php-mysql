<?php
require_once "UsuarioDDBB.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni = $_POST["dni"] ?? null;
    $nombre = $_POST["nombre"] ?? null;
    $apellidos = $_POST["apellidos"] ?? null;
    $email = $_POST["email"] ?? null;
    $password = $_POST["password"] ?? null;

    if ($dni && $nombre && $apellidos && $email && $password) {
        $conexion = new mysqli("db", "root", "Ciclo2gs", "tienda");

        $stmt = $conexion->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows > 0) {
            $error = "El correo ya está registrado.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conexion->prepare(
                "INSERT INTO usuarios (dni, apellidos, nombre, email, password, rol)
                 VALUES (?, ?, ?, ?, ?, 0)"
            );
            $stmt->bind_param("sssss", $dni, $apellidos, $nombre, $email, $hash);
            $stmt->execute();

            $_SESSION["email"] = $email;
            header("Location: login.php");
            exit;
        }
    } else {
        $error = "Todos los campos son obligatorios.";
    }
}
?>

<html>
<body>
<h2>Registro</h2>

<?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<form action="registro.php" method="post">
    DNI: <input type="text" name="dni" required><br><br>
    Nombre: <input type="text" name="nombre" required><br><br>
    Apellidos: <input type="text" name="apellidos" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Registrarme</button>
</form>

<form action="index.php">
    <button type="submit">Volver</button>
</form>
</body>
</html>