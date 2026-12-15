<?php
$nombreCookie = 'nombre';
$expiracion = time() + (30 * 24 * 60 * 60); 
$nombreUsuario = $_COOKIE[$nombreCookie] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty(trim($_POST['nombre'] ?? ''))) {
    $nombreUsuario = htmlspecialchars(trim($_POST['nombre']), ENT_QUOTES, 'UTF-8');
    setcookie($nombreCookie, $nombreUsuario, $expiracion, "/");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrar'])) {
    setcookie($nombreCookie, '', time() - 3600, "/");
    $nombreUsuario = '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title> Saludo personalizado</title>
</head>
<body>
    <?php if ($nombreUsuario !== ''): ?>
        <h1>¡Hola de nuevo, <?= $nombreUsuario ?>!</h1>
        <form method="post">
            <button type="submit" name="borrar">No soy <?= $nombreUsuario ?></button>
        </form>
    <?php else: ?>
        <h1>Bienvenido</h1>
        <form method="post">
            <label for="nombre">Introduce tu nombre:</label>
            <input type="text" id="nombre" name="nombre" required>
            <button type="submit">Guardar</button>
        </form>
    <?php endif; ?>
</body>
</html>
