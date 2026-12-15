<?php
$nombreCookie = 'tamano_letra';
$expiracion = time() + (30 * 24 * 60 * 60); 

$tamanosPermitidos = ['pequena' => '14px', 'normal'  => '16px', 'grande'  => '20px'];

if (isset($_GET['tamano']) && array_key_exists($_GET['tamano'], $tamanosPermitidos)) {
    $seleccion = $_GET['tamano'];
    setcookie($nombreCookie, $seleccion, $expiracion, "/");
} elseif (isset($_COOKIE[$nombreCookie]) && array_key_exists($_COOKIE[$nombreCookie], $tamanosPermitidos)) {
    $seleccion = $_COOKIE[$nombreCookie];
} else {
    $seleccion = 'normal'; 
}

$pxActual = $tamanosPermitidos[$seleccion];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Tamaño de letra</title>
    <style>
        body { font-size: <?= $pxActual ?>; font-family: sans-serif; }
    </style>
</head>
<body>
    <h1>Selector de tamaño de texto (Actual: <?= $seleccion ?> - <?= $pxActual ?>)</h1>
    <p>Este texto cambiará de tamaño según tu elección y se recordará durante 30 días.</p>
    
    <a href="?tamano=pequena"><button type="button">Pequeña (14px)</button></a>
    <a href="?tamano=normal"><button type="button">Normal (16px)</button></a>
    <a href="?tamano=grande"><button type="button">Grande (20px)</button></a>
</body>
</html>
