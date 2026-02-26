<?php
require_once "UsuarioDDBB.php";
require_once "Usuario.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST["email"];
    $password = $_POST["password"];

    $conexion = new UsuarioDDBB("db", "root", "Ciclo2gs", "tienda");

    if ($conexion->validarUsuario($email, $password)) {
        $_SESSION["email"] = $email;
        header("Location: productos.php");
        exit;
    } else {
        $error = "Correo o contraseña incorrectos.";
    }
}
?>
<html>
<body>
<h2>Iniciar Sesión</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form action="index.php" method="post">
    Email: <input type="email" name="email" required><br><br>
    Contraseña: <input type="password" name="password" required><br><br>
    <button type="submit">Iniciar sesión</button>
</form>
<form action="registro.php" method="post">
    <button type="submit">Registrarme</button>
</form>
</body>
</html>
