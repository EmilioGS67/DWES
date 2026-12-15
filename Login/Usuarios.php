<?php
// Usuarios de prueba. Las contraseñas están guardadas como hash, nunca en claro.
// ane → ane1234
// marana → profe2026
// Para crear un hash nuevo: echo password_hash("tu_contraseña", PASSWORD_DEFAULT);
$usuarios = [
"ane" => [
"nombre" => "Ane Etxeberria",
"password" =>
'$2y$10$iHB1vHlFFYiTJxMNM4Gey.VHZCwfmh6QArUYzLoIQXc6I8o/vWM7G',
"rol" => "alumno",
],
"marana" => [
"nombre" => "Mikel Arana",
"password" =>
'$2y$10$N5gH/Dd8T94hHndLzWkhDe5x0dBYs3zPinzvG1u5TdqcnVpwixyEe',
"rol" => "profesor",
],
];