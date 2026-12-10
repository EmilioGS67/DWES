<?php
$frase = "Hola mundo maravilloso de PHP"; 

$palabras = explode(" ", trim($frase)); 

$cantidad = count($palabras); 

$masLarga = "";
foreach ($palabras as $palabra) { 
    if (mb_strlen($palabra, 'UTF-8') > mb_strlen($masLarga, 'UTF-8')) {
        $masLarga = $palabra;
    }
}

$alReves = implode(" ", array_reverse($palabras)); 

$contienePHP = in_array("PHP", $palabras) ? "Sí" : "No"; 

echo "Frase original: $frase<br>";
echo "Número de palabras: $cantidad<br>"; 
echo "Palabra más larga: $masLarga<br>"; 
echo "Frase al revés: $alReves<br>"; 
echo "¿Contiene 'PHP'?: $contienePHP<br>"; 
