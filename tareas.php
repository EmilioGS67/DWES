<?php

$tareas = [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!empty($_POST['datos_tareas'])) {

        $tareas = json_decode($_POST['datos_tareas'], true) ?? [];
    }

    if (isset($_POST['eliminar'])) {
        $indice_a_borrar = (int)$_POST['eliminar'];
        
        if (isset($tareas[$indice_a_borrar])) {
            unset($tareas[$indice_a_borrar]);
            $tareas = array_values($tareas);
        }
    }

    if (isset($_POST['agregar'])) {
        $texto = trim($_POST['texto'] ?? '');
        $prioridad = $_POST['prioridad'] ?? 'media';

        if ($texto === '') {
            $error = 'El texto de la tarea no puede estar vacío.';
        } else { 
            $tareas[] = [
                'texto' => $texto,
                'prioridad' => $prioridad
            ];
        }
    }

    $pesos = [
        'alta' => 1,
        'media' => 2,
        'baja' => 3
    ];

    usort($tareas, function($a, $b) use ($pesos) {
        return $pesos[$a['prioridad']] <=> $pesos[$b['prioridad']];
    });
}

$total_tareas = count($tareas);
$conteo = [
    'alta' => 0,
    'media' => 0,
    'baja' => 0
];

foreach ($tareas as $t) {
    if (isset($conteo[$t['prioridad']])) {
        $conteo[$t['prioridad']]++;
    }
}

$tareas_json = htmlspecialchars(json_encode($tareas));
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestor de Tareas</title>
</head>
<body>

    <h2>Nueva Tarea</h2>

    <?php if ($error !== ''): ?>
        <p style="color: red;"><strong>Error:</strong> <?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST" action="tareas.php">
        <label>Tarea:</label>
        <input type="text" name="texto" placeholder="Ej: Estudiar PHP">
        
        <label>Prioridad:</label>
        <select name="prioridad">
            <option value="alta">Alta</option>
            <option value="media" selected>Media</option>
            <option value="baja">Baja</option>
        </select>

        <input type="hidden" name="datos_tareas" value="<?php echo $tareas_json; ?>">

        <button type="submit" name="agregar">Añadir tarea</button>
    </form>

    <hr>

    <h3>Resumen</h3>
    <p>
        <strong>Total de tareas:</strong> <?php echo $total_tareas; ?> | 
        <strong>Alta:</strong> <?php echo $conteo['alta']; ?> | 
        <strong>Media:</strong> <?php echo $conteo['media']; ?> | 
        <strong>Baja:</strong> <?php echo $conteo['baja']; ?>
    </p>

    <?php if ($total_tareas === 0): ?>
        <p>No hay tareas pendientes.</p>
    <?php else: ?>
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Tarea</th>
                    <th>Prioridad</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tareas as $indice => $tarea): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($tarea['texto']); ?></td>
                        <td><?php echo ucfirst(htmlspecialchars($tarea['prioridad'])); ?></td>
                        <td>
                            <form method="POST" action="tareas.php" style="margin:0;">
                                <input type="hidden" name="datos_tareas" value="<?php echo $tareas_json; ?>">
                                <button type="submit" name="eliminar" value="<?php echo $indice; ?>">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>
</html>
