<?php
session_start();
require "usuarios.php";
// Si ya ha iniciado sesión, no tiene sentido volver a pedírsela
if (isset($_SESSION["usuario"])) {
header("Location: privada.php");
exit;
}

$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$usuario = trim($_POST["usuario"] ?? "");
$password = $_POST["password"] ?? "";
if (array_key_exists($usuario, $usuarios) && password_verify($password,
$usuarios[$usuario]["password"])) {
session_regenerate_id(true); // nuevo identificador al entrar
$_SESSION["usuario"] = $usuario;
$_SESSION["nombre"] = $usuarios[$usuario]["nombre"];
$_SESSION["rol"] = $usuarios[$usuario]["rol"];
header("Location: privada.php");
exit;
}
$error = "Usuario o contraseña incorrectos"; // mismo mensaje en los dos casos
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Iniciar sesión</title>
</head>
<body>
<h1>Iniciar sesión</h1>
<?php if ($error !== "") { ?>
<p style="color: red"><?= $error ?></p>
<?php } ?>
<form method="post">
<p>
<label for="usuario">Usuario:</label>
<input type="text" name="usuario" id="usuario" required>
</p>
<p>
<label for="password">Contraseña:</label>
<input type="password" name="password" id="password" required>
</p>

<button type="submit">Entrar</button>
</form>
</body>
</html>