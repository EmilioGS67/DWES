<?php

session_start(); 
// Array de productos
$precios = [
    "huevos" => 2.50,
    "leche"  => 1.20,
    "queso"  => 6.75,
    "miel"   => 8.00,
];

// Se crea el carro
$carrito = [];

// Se recuperan datos si ya exiten antes
if (isset($_POST['carrito'])) {
    $carrito = $_POST['carrito'];
}

// Comprueba si se ha enviado el formulario para añadir un producto
if (isset($_POST['producto']) && isset($_POST['cantidad'])) {
    $producto = $_POST['producto'];
    $cantidad = (int) $_POST['cantidad'];

    // Verifica que el producto exista y la cantidad sea mayor que 1
    if (isset($precios[$producto]) && $cantidad >= 1) {
        if (isset($carrito[$producto])) {
            // Si ya estaba en el carrito, se suma la cantidad
            $carrito[$producto] = $carrito[$producto] + $cantidad;
        } else {
            // Si no estaba, lo añade de nuevo
            $carrito[$producto] = $cantidad;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>El Ratón Vacilón™ Ultramarinos</title>
    <style>
        body {
            background-color: bisque;
            font-family: Rockwell;
        }
    </style>
</head>
<body>

    <h1>El Ratón Vacilón™ Ultramarinos</h1>

    <!--Formulario por post-->
    <form method="post">
        <?php
        // Se guarda el estado actual del carrito en campos ocultos para no perderlo al recargar
        foreach ($carrito as $prod => $cant) {
            echo "<input type='hidden' name='carrito[$prod]' value='$cant'>";
        }
        ?>

        <label>Producto:</label>
        <select name="producto">
            <?php
            foreach ($precios as $producto => $precio) {
                echo "<option value='$producto'>$producto</option>";
            }
            ?>
        </select>

        <label>Cantidad:</label>
        <input type="number" name="cantidad" min="1" value="1" required>

        <button type="submit">Añadir</button>
    </form>

    <br>

    <!--Muestra carrito o un mensaje si está vacío-->
    <?php
    if (empty($carrito)) {
        echo "<p>El carrito está vacío</p>";
    } else {
    ?>
        <table border="1" cellpadding="5">
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio unidad</th>
                <th>Subtotal</th>
            </tr>

            <?php
            $total = 0;

            foreach ($carrito as $producto => $cantidad) {
                $precioUnidad = $precios[$producto];
                $subtotal = $precioUnidad * $cantidad;
                $total = $total + $subtotal;

                // Se formatea los números con 2 decimales y coma
                $precioFormateado = number_format($precioUnidad, 2, ',', '.');
                $subtotalFormateado = number_format($subtotal, 2, ',', '.');

                echo "<tr>";
                echo "<td>$producto</td>";
                echo "<td>$cantidad</td>";
                echo "<td>$precioFormateado €</td>";
                echo "<td>$subtotalFormateado €</td>";
                echo "</tr>";
            }

            $totalFormateado = number_format($total, 2, ',', '.');
            ?>

            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?php echo $totalFormateado; ?> €</strong></td>
            </tr>
        </table>
    <?php
    }
    ?>

</body>
</html>
