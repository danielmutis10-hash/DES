<?php
include "funciones_fichero7.php";

$origenInput = trim($_POST["origen"] ?? "");
$destinoInput = trim($_POST["destino"] ?? "");
$operacion = $_POST["operacion"] ?? "copiar";

$mensajeOk = "";
$error = "";
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enviado = true;
    $origenResuelta = preparar_ruta($origenInput);
    $destinoResuelta = preparar_ruta($destinoInput);

    $mensajeOk = ejecutar_operacion_fichero($origenResuelta, $destinoResuelta, $operacion, $error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>fichero7.php</title>
</head>
<body>
    <h1>7. fichero7.php</h1>
    <p>Operaciones de sistema de ficheros</p>

    <form action="fichero7.php" method="post">
        <p>
            <label for="origen">Fichero Origen (Ruta/nombre): *</label><br>
            <input type="text" id="origen" name="origen" size="45" value="<?= htmlspecialchars($origenInput, ENT_QUOTES, "UTF-8") ?>" placeholder="c:\datos\prueba.txt">
        </p>

        <p>
            <label for="destino">Fichero Destino (Ruta/nombre):</label><br>
            <input type="text" id="destino" name="destino" size="45" value="<?= htmlspecialchars($destinoInput, ENT_QUOTES, "UTF-8") ?>" placeholder="c:\profesor\copia.txt">
        </p>

        <p>Operación:</p>
        <label>
            <input type="radio" name="operacion" value="copiar" <?= $operacion === "copiar" ? "checked" : "" ?>>
            Copiar fichero
        </label><br>

        <label>
            <input type="radio" name="operacion" value="renombrar" <?= $operacion === "renombrar" ? "checked" : "" ?>>
            Renombrar fichero
        </label><br>

        <label>
            <input type="radio" name="operacion" value="borrar" <?= $operacion === "borrar" ? "checked" : "" ?>>
            Borrar fichero
        </label><br><br>

        <button type="submit">Ejecutar operación</button>
        <a href="fichero7.php">Borrar</a>
    </form>

    <?php if ($enviado) { ?>
        <h2>Resultado de la operación</h2>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php } else { ?>
            <p style="color: green;"><strong><?= htmlspecialchars($mensajeOk, ENT_QUOTES, "UTF-8") ?></strong></p>
            <p>Origen: <?= htmlspecialchars($origenInput, ENT_QUOTES, "UTF-8") ?></p>
            <?php if ($operacion !== "borrar") { ?>
                <p>Destino: <?= htmlspecialchars($destinoInput, ENT_QUOTES, "UTF-8") ?></p>
            <?php } ?>
        <?php } ?>
    <?php } ?>
</body>
</html>