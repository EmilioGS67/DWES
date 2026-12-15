<?php
require "seguridad.php";
exigirLogin();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Zona privada</title>
</head>
<body>
<h1>Hola, <?= htmlspecialchars($_SESSION["nombre"]) ?></h1>
<p>Has entrado como <strong><?= $_SESSION["rol"] ?></strong>.</p>
<?php if ($_SESSION["rol"] === "profesor") { ?>
<p><a href="notas.php">Poner notas</a></p>
<?php } ?>
<p><a href="logout.php">Cerrar sesión</a></p>
</body>
</html>