<?php
$productos = ["Teclado" => 25.50, "Ratón" => 15.00, "Monitor" => 120.99, "Auriculares" => 30.00];

$productosCodificados = htmlspecialchars(json_encode($productos));

?>

    <form method="post" action="productos.php">
        <input type="hidden" name="datos" value="<?php echo $productosCodificados; ?>">
        <input type="submit" value="Enviar">
    </form>

    <?php

    if (isset($_POST['datos'])) {
        $lista = json_decode($_POST['datos'], true);

        echo "<br><table border='1'>";
        echo "<tr><th>Producto</th><th>Precio</th></tr>";

        foreach ($lista as $producto => $precio) {
            echo "<tr>";
            echo "<td>$producto</td>";
            echo "<td>$precio €</td>";
            echo "</tr>";
        }

        echo "</table>";
    }
    ?>
</html>
