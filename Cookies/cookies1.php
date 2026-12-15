<?php
$nombreCookie = 'visitas_anual';
$expiracion = time() + (365 * 24 * 60 * 60); 

$visitas = isset($_COOKIE[$nombreCookie]) ? (int)$_COOKIE[$nombreCookie] + 1 : 1;

setcookie($nombreCookie, (string)$visitas, $expiracion, "/");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Contador para siempre</title>
</head>
<body>
    <h1>Contador de visitas anual</h1>
    <p>Has visitado esta página <strong><?= $visitas ?></strong> veces.</p>
</body>
</html>
