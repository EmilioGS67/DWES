<?php 

$producto = ["Queso" => 5, "Pan" => 1, "Ford Fiesta" => 2000, "Sugus" => 0.2];

$productoE = json_encode($producto);

?>

<form method="post">
    <input type="hidden" id="datos" value="<?php echo htmlspecialchars($productoE)?>">
    <button type="submit">Enviar</button>
</form>

<?php if (!empty($productoE)) {
    
    echo "Hola";

    }else{
        echo "El array no contiene valores";
    }   
?>