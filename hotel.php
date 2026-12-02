<?php
$habitaciones = ["individual" => 60, "doble" => 90, "suite" => 150];

function calcularDescuento($noches, $esFidelizado) {
    if ($noches >= 14) {
        $porcentaje = 15;
    } elseif ($noches >= 7) {
        $porcentaje = 10;
    } elseif ($noches >= 3) {
        $porcentaje = 5;
    } else {
        $porcentaje = 0;
    }

    if ($esFidelizado) {
        $porcentaje += 5;
    }

    return $porcentaje;
}

function calcularExtras($base, $totalHab, $noches, $desayuno, $lateCheckout) {
    $preciosDesayuno = [
        "sin" => 0,
        "basico" => 6,
        "buffet" => 12
    ];

    $costeDesayuno = ($preciosDesayuno[$desayuno] ?? 0) * $totalHab * $noches;
    $costeLateCheckout = 0;

    if ($lateCheckout && $base < 600) {
        $costeLateCheckout = 20;
    }

    return $costeDesayuno + $costeLateCheckout;
}

function calcularReserva($cantidades, $noches, $esFidelizado, $desayuno, $lateCheckout, &$subtotal, &$descuento, &$extras, $iva = 0.10) {
    global $habitaciones;

    $subtotal = 0;
    $totalHab = 0;

    foreach ($habitaciones as $tipo => $precio) {
        $cant = $cantidades[$tipo];
        $subtotal += $precio * $cant * $noches;
        $totalHab += $cant;
    }

    $porcentajeDesc = calcularDescuento($noches, $esFidelizado);
    $descuento = $subtotal * ($porcentajeDesc / 100);
    $base = $subtotal - $descuento;
    $extras = calcularExtras($base, $totalHab, $noches, $desayuno, $lateCheckout);

    return ($subtotal - $descuento + $extras) * (1 + $iva);
}

$errores = [];
$mostrarResumen = false;

$nombre = "";
$email = "";
$cantidades = ["individual" => 0, "doble" => 0, "suite" => 0];
$noches = 1;
$tipoCliente = "normal";
$desayuno = "sin";
$lateCheckout = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $nochesInput = $_POST["noches"] ?? "";
    $tipoCliente = $_POST["tipo_cliente"] ?? "normal";
    $desayuno = $_POST["desayuno"] ?? "sin";
    $lateCheckout = isset($_POST["late_checkout"]);

    if ($nombre === "") {
        $errores[] = "El nombre no puede estar vacío.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido.";
    }

    $totalHabitaciones = 0;
    foreach (["individual", "doble", "suite"] as $tipo) {
        $valor = $_POST["cantidades"][$tipo] ?? "";
        $entero = filter_var($valor, FILTER_VALIDATE_INT, [
            "options" => ["min_range" => 0, "max_range" => 10]
        ]);

        if ($entero === false) {
            $errores[] = "La cantidad de habitaciones '$tipo' debe ser un entero entre 0 y 10.";
            $cantidades[$tipo] = 0;
        } else {
            $cantidades[$tipo] = $entero;
            $totalHabitaciones += $entero;
        }
    }

    if ($totalHabitaciones === 0) {
        $errores[] = "Debes reservar al menos una habitación.";
    }

    $nochesVal = filter_var($nochesInput, FILTER_VALIDATE_INT, [
        "options" => ["min_range" => 1, "max_range" => 30]
    ]);

    if ($nochesVal === false) {
        $errores[] = "El número de noches debe ser un entero entre 1 y 30.";
    } else {
        $noches = $nochesVal;
    }

    if (empty($errores)) {
        $esFidelizado = ($tipoCliente === "fidelizado");
        $subtotal = 0;
        $descuento = 0;
        $extras = 0;
        $ivaPorcentaje = 0.10;

        $total = calcularReserva(
            $cantidades,
            $noches,
            $esFidelizado,
            $desayuno,
            $lateCheckout,
            $subtotal,
            $descuento,
            $extras,
            $ivaPorcentaje
        );

        $porcentajeDescuento = calcularDescuento($noches, $esFidelizado);
        $baseImponible = $subtotal - $descuento + $extras;
        $importeIva = $baseImponible * $ivaPorcentaje;
        $mostrarResumen = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reserva de Hotel</title>
    <style>
        body {
            background-color: bisque;
            font-family: Rockwell;
        }

        fieldset {
          border: 2px, solid, black;  
        }
    </style>
</head>
<body>
    <h1>Bienvenido al hotel Pepe B. Otones</h1>

    <?php if (!empty($errores)) { ?>
        <div style="color: red;">
            <ul>
                <?php foreach ($errores as $error) { ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php } ?>
            </ul>
        </div>
    <?php } ?>

    <form method="POST" action="hotel.php">
        <p>
            <label>Nombre: <input type="text" name="nombre" value="<?php echo htmlspecialchars($nombre); ?>"></label>
        </p>
        <p>
            <label>Email: <input type="text" name="email" value="<?php echo htmlspecialchars($email); ?>"></label>
        </p>

        <fieldset>
            <legend>Habitaciones (0 a 10)</legend>
            <p>
                <label>Individual (60 €/noche):
                    <input type="number" name="cantidades[individual]" min="0" max="10" value="<?php echo $cantidades["individual"]; ?>">
                </label>
            </p>
            <p>
                <label>Doble (90 €/noche):
                    <input type="number" name="cantidades[doble]" min="0" max="10" value="<?php echo $cantidades["doble"]; ?>">
                </label>
            </p>
            <p>
                <label>Suite (150 €/noche):
                    <input type="number" name="cantidades[suite]" min="0" max="10" value="<?php echo $cantidades["suite"]; ?>">
                </label>
            </p>
        </fieldset>

        <p>
            <label>Número de noches (1 a 30):
                <input type="number" name="noches" min="1" max="30" value="<?php echo $noches; ?>">
            </label>
        </p>

        <p>Tipo de cliente:
            <label><input type="radio" name="tipo_cliente" value="normal" <?php echo ($tipoCliente === "normal") ? "checked" : ""; ?>> Normal</label>
            <label><input type="radio" name="tipo_cliente" value="fidelizado" <?php echo ($tipoCliente === "fidelizado") ? "checked" : ""; ?>> Fidelizado</label>
        </p>

        <p>
            <label>Desayuno:
                <select name="desayuno">
                    <option value="sin" <?php echo ($desayuno === "sin") ? "selected" : ""; ?>>Sin desayuno (0 €)</option>
                    <option value="basico" <?php echo ($desayuno === "basico") ? "selected" : ""; ?>>Básico (6 €/hab/noche)</option>
                    <option value="buffet" <?php echo ($desayuno === "buffet") ? "selected" : ""; ?>>Buffet (12 €/hab/noche)</option>
                </select>
            </label>
        </p>

        <p>
            <label>
                <input type="checkbox" name="late_checkout" <?php echo $lateCheckout ? "checked" : ""; ?>>
                Late checkout (20 € fijos, gratis si base &ge; 600 €)
            </label>
        </p>

        <button type="submit">Calcular reserva</button>
    </form>

    <?php if ($mostrarResumen) { ?>
        <hr>
        <h2>Resumen de la reserva</h2>
        <p><strong>Cliente:</strong> <?php echo htmlspecialchars($nombre); ?></p>
        <ul>
            <?php foreach ($cantidades as $tipo => $cant) { ?>
                <?php if ($cant > 0) { ?>
                    <li>Habitación <?php echo ucfirst($tipo); ?>: <?php echo $cant; ?> hab. x <?php echo $noches; ?> noches</li>
                <?php } ?>
            <?php } ?>
        </ul>
        <p><strong>Subtotal:</strong> <?php echo number_format($subtotal, 2, ",", "."); ?> €</p>
        <p><strong>Descuento (<?php echo $porcentajeDescuento; ?> %):</strong> -<?php echo number_format($descuento, 2, ",", "."); ?> €</p>
        <p><strong>Extras:</strong> <?php echo number_format($extras, 2, ",", "."); ?> €</p>
        <p><strong>IVA (10 %):</strong> <?php echo number_format($importeIva, 2, ",", "."); ?> €</p>
        <p><strong>Total:</strong> <?php echo number_format($total, 2, ",", "."); ?> €</p>
    <?php } ?>
</body>
</html>
