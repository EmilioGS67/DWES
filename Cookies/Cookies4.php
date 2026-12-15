<?php
$cookieConsent = 'consentimiento_cookies';
$cookieVisitas = 'visitas_consentidas';
$unAno = time() + (365 * 24 * 60 * 60);

$estado = $_COOKIE[$cookieConsent] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['decision'])) {
    if ($_POST['decision'] === 'aceptar') {
        $estado = 'aceptado';
        setcookie($cookieConsent, $estado, $unAno, "/");
    } elseif ($_POST['decision'] === 'rechazar') {
        $estado = 'rechazado';
        setcookie($cookieConsent, $estado, $unAno, "/");
        setcookie($cookieVisitas, '', time() - 3600, "/");
    }
}

$visitas = 0;
if ($estado === 'aceptado') {
    $visitas = isset($_COOKIE[$cookieVisitas]) ? (int)$_COOKIE[$cookieVisitas] + 1 : 1;
    setcookie($cookieVisitas, (string)$visitas, $unAno, "/");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aviso de cookies</title>
    <style>
        .banner { background: #f0f0f0; padding: 15px; border: 1px solid #ccc; margin-bottom: 20px; }
    </style>
</head>
<body>

    <?php if ($estado === null): ?>
        <div class="banner">
            <p>Esta web usa cookies</p>
            <form method="post">
                <button type="submit" name="decision" value="aceptar">Aceptar</button>
                <button type="submit" name="decision" value="rechazar">Rechazar</button>
            </form>
        </div>
    <?php endif; ?>

    <h1>Contenido de la página</h1>

    <?php if ($estado === 'aceptado'): ?>
        <p>Visitas registradas: <strong><?= $visitas ?></strong></p>
    <?php elseif ($estado === 'rechazado'): ?>
        <p><strong>Contador desactivado</strong></p>
    <?php else: ?>
        <p>El contador está en espera hasta que elijas una opción en el aviso.</p>
    <?php endif; ?>

</body>
</html>
