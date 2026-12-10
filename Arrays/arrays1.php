<?php
$temp = [18, 21, 25, 19, 23, 27, 22];

$suma = 0;
$max = $temp[0];
$min = $temp[0];

foreach ($temp as $indice => $grados) { 
    echo "Día " . ($indice + 1) . ": " . $grados . " ºC<br>"; 
    
    $suma += $grados;
    if ($grados > $max) {
        $max = $grados;
    }
    if ($grados < $min) {
        $min = $grados;
    }
}

$media = $suma / count($temp);

echo "<hr>";
echo "Media: " . number_format($media, 2, ',', '.') . " ºC<br>"; 
echo "Máxima: $max ºC<br>"; 
echo "Mínima: $min ºC<br>"; 
