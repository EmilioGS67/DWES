<?php
$vista = $_GET['pagina'] ?? 'origen';

if ($vista === 'origen') {

    $pedido = [
        'producto' => 'Hamburguesa doble',
        'cantidad' => 2,
        'extras'   => ['Queso extra', 'Bacon', 'Salsa barbacoa']
    ];

    $jsonPedido = json_encode($pedido);
    $urlDestino = '?pagina=destino&pedido=' . urlencode($jsonPedido);

    echo '<h1>Origen del pedido</h1>';
    echo '<a href="' . htmlspecialchars($urlDestino) . '">Enviar pedido a destino</a>';

} elseif ($vista === 'destino') {

    echo '<h1>Destino del pedido</h1>';

    if (isset($_GET['pedido'])) {

        $datos = json_decode($_GET['pedido'], true);

        if (is_array($datos) && isset($datos['producto'], $datos['cantidad'])) {
            $producto = htmlspecialchars((string) $datos['producto']);
            $cantidad = htmlspecialchars((string) $datos['cantidad']);

            echo "<p><strong>Producto:</strong> $producto</p>";
            echo "<p><strong>Cantidad:</strong> $cantidad</p>";

            if (isset($datos['extras']) && is_array($datos['extras'])) {
                echo '<p><strong>Extras:</strong></p><ul>';
                foreach ($datos['extras'] as $extra) {
                    echo '<li>' . htmlspecialchars((string) $extra) . '</li>';
                }
                echo '</ul>';
            }
        } else {
            echo '<p>Datos no válidos</p>';
        }
    } else {
        echo '<p>Datos no válidos</p>';
    }

    echo '<p><a href="?pagina=origen">Volver al origen</a></p>';
}
?>
