<?php
$semana = ["Lunes", "Martes", "Miércoles", "Jueves", "Viernes", "Sábado", "Domingo"]; 

echo "Primer día: " . reset($semana) . "<br>"; 
echo "Último día: " . end($semana) . "<br>"; 
echo "Penúltimo día: " . prev($semana) . "<br>"; 
echo "Posición (clave) del penúltimo: " . key($semana) . "<br>"; 
