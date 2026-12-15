<?php
$nombreCookie = 'vistos_recientemente';
$expiracion = time() + (30 * 24 * 60 * 60); 

$productos = ['Teclado Mecánico', 'Ratón Inalámbrico', 'Monitor 27"', 'Auriculares Bluetooth', 'Webcam HD', 'Alfombrilla XL'];

$vistos = [];
if (isset($_COOKIE[$nombreCookie])) {
    $decodificado = json_decode($_COOKIE[$nombreCookie], true);
    if (is_array($decodificado)) {
        $vistos = $decodificado;
    }
}

if (isset($_GET['ver']) && in_array($_GET['ver'], $productos, true)) {
    $productoActual = $_GET['ver'];

    $vistos = array_filter($vistos, fn($item) => $item !== $productoActual);

    array_unshift($vistos, $productoActual);

    $vistos = array_slice($vistos, 0, 3);

    setcookie($nombreCookie, json_encode($vistos), $expiracion, "/");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vistos recientemente</title>
</head>
<body>
    <h1>Catálogo de productos</h1>
    <ul>
        <?php foreach ($productos as $prod): ?>
            <li>
                <a href="?ver=<?= urlencode($prod) ?>"><?= htmlspecialchars($prod) ?></a>
            </li>
        <?php endforeach; ?>
    </ul>

    <hr>
    <p>
        <strong>Vistos recientemente:</strong>
        <?= !empty($vistos) ? htmlspecialchars(implode(', ', $vistos)) : 'Ningún producto visto aún.' ?>
    </p>
</body>
</html>
