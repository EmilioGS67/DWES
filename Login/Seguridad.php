<?php
// Se incluye al principio de cada página privada.
session_start();
function exigirLogin() {
if (!isset($_SESSION["usuario"])) {
header("Location: login.php");
exit;
}
}
function exigirRol($rol) {
exigirLogin();
if ($_SESSION["rol"] !== $rol) {
http_response_code(403);
echo "<h1>Acceso denegado</h1><p>Esta página es solo para el rol: " .
htmlspecialchars($rol) . "</p>";
echo '<p><a href="privada.php">Volver</a></p>';
exit;
}
}