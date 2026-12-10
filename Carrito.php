<?php

$productosDisponibles = [
    'Camiseta',
    'Pantalón',
    'Zapatillas',
    'Gorra'
];

$carrito = [];
if (isset($_POST['carrito_json'])) {
    $decodificado = json_decode($_POST['carrito_json'], true);
    if (is_array($decodificado)) {
        $carrito = $decodificado;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['producto'])) {
    $productoElegido = $_POST['producto'];

    if (in_array($productoElegido, $productosDisponibles, true)) {
        if (isset($carrito[$productoElegido])) {
            $carrito[$productoElegido]++;
        } else {
            $carrito[$productoElegido] = 1;
        }
    }
}

$carritoJson = json_encode($carrito);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito en un archivo</title>
</head>
<body>

    <h1>Tienda sencilla</h1>

    <form method="post" action="">
        <label for="producto">Elige un producto:</label>
        <select name="producto" id="producto">
            <?php foreach ($productosDisponibles as $prod): ?>
                <option value="<?php echo htmlspecialchars($prod); ?>">
                    <?php echo htmlspecialchars($prod); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input type="hidden" name="carrito_json" value="<?php echo htmlspecialchars($carritoJson); ?>">

        <button type="submit">Añadir</button>
    </form>

    <h2>Contenido del carrito</h2>

    <?php if (empty($carrito)): ?>
        <p>El carrito está vacío.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($carrito as $producto => $cantidad): ?>
                <li>
                    <?php echo htmlspecialchars((string) $producto); ?>: 
                    <strong><?php echo (int) $cantidad; ?></strong> unidad(es)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</body>
</html>
                          