<?php

$agenda = [];


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (!empty($_POST['datos_agenda'])) {

        $agenda = unserialize($_POST['datos_agenda']);
    }

    $nombre = trim($_POST['nombre']);
    $telefono = trim($_POST['telefono']);

    if (!empty($nombre) && !empty($telefono)) {
        $agenda[] = [
            'nombre' => $nombre,
            'telefono' => $telefono
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agenda de Contactos</title>
</head>
<body>

    <h2>Añadir nuevo contacto</h2>
    
    <form method="POST" action="agenda.php">
        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>
        
        <label>Teléfono:</label>
        <input type="text" name="telefono" required>
        <br><br>

        <input type="hidden" name="datos_agenda" value="<?php echo htmlspecialchars(serialize($agenda)); ?>">

        <button type="submit">Guardar contacto</button>
    </form>

    <hr>

    <h2>Lista de contactos</h2>

    <?php if (empty($agenda)): ?>
        <p>No hay contactos en la agenda todavía.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($agenda as $contacto): ?>
                <li>
                    <strong><?php echo htmlspecialchars($contacto['nombre']); ?>:</strong> 
                    <?php echo htmlspecialchars($contacto['telefono']); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</body>
</html>
