<?php

// Ejercicio 1

$datos = ["Jon", 20, [6, 7, 10]];

echo serialize($datos);
$serializeL = strlen(serialize($datos));
echo " | Longitud: " . $serializeL;

echo "<br>";

echo json_encode($datos);
$jsonL = strlen(json_encode($datos));
echo " | Longitud: " . $jsonL;

echo "<br>";
echo "<br>";

$serializeR = unserialize(serialize($datos));
$jsonR = json_decode(json_encode($datos));

if ($serializeR == $jsonR){
    echo "Su longitud conincide";
} else {
    echo "Su longitud no coincide";
}

echo "<br>"; echo "<br>"; echo "<br>";

// Ejercicio 2

$alumno = ["Joao" => [21, 7, 8, 10]];

$alumnoJ = json_encode($alumno);
echo $alumnoJ;

echo "<br>";

$alumnoJD = json_decode($alumnoJ);

foreach($alumnoJD as $nombreA => $datos2){
    $mediaNotas = ($datos2[1] + $datos2[2] + $datos2[3])/3;

    echo $nombreA;
    echo "<br>";
    echo "Media de las notas de " . $nombreA . ": " . $mediaNotas;
}

?>