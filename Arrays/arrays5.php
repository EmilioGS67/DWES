<?php
$alumno = [
    "nombre" => "Ane",
    "apellido1" => "Etxeberria",
    "apellido2" => "García"
]; 


$iniNombre = mb_substr($alumno["nombre"], 0, 1, 'UTF-8'); 
$apellido1 = $alumno["apellido1"]; //
$iniApellido2 = mb_substr($alumno["apellido2"], 0, 1, 'UTF-8'); 

$usuario = mb_strtolower($iniNombre . $apellido1 . $iniApellido2, 'UTF-8'); 

$buscar = ['á', 'é', 'í', 'ó', 'ú', 'ñ']; 
$reemplazar = ['a', 'e', 'i', 'o', 'u', 'n']; 
$usuarioLimpio = str_replace($buscar, $reemplazar, $usuario); 

$correo = $usuarioLimpio . "@ikasle.eus"; 
echo $correo; 
