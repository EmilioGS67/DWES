<?php
$visitas = ["lunes" => 300, "martes" => 186, "miércoles" => 190, "jueves" => 175, "viernes" => 240]; 

$total = 0;
$maxVisitas = -1;
$diaTop = "";

foreach ($visitas as $dia => $cantidad) { 
    echo "El día $dia ha tenido $cantidad visitas.<br>"; 
    $total += $cantidad;

    if ($cantidad > $maxVisitas) {
        $maxVisitas = $cantidad;
        $diaTop = $dia;
    }
}

echo "<hr>";
echo "Total de la semana: $total visitas.<br>"; 
echo "Día con más visitas: $diaTop ($maxVisitas visitas).<br>"; 
