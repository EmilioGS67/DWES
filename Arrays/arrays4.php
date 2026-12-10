<?php
$nombre = " aNE etxeBERRIA garcía "; 

$limpio = trim($nombre); //

$sinDoblesEspacios = preg_replace('/\s+/', ' ', $limpio); 

$minusculas = mb_strtolower($sinDoblesEspacios, 'UTF-8'); 
$bonito = mb_convert_case($minusculas, MB_CASE_TITLE, 'UTF-8'); 

echo $bonito; 
