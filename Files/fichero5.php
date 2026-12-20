<?php
include "funciones_fichero5.php";

$rutaInput = trim($_POST["ruta"] ?? "");
$operacion = $_POST["operacion"] ?? "todo";
$numLinea = (int)($_POST["num_linea"] ?? 1);
$numPrimeras = (int)($_POST["num_primeras"] ?? 5);

if ($numLinea < 1) {
    $numLinea = 1;
}
if ($numPrimeras < 1) {
    $numPrimeras = 1;
}

$resultado = array();
$error = "";
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enviado = true;
    $rutaResuelta = preparar_ruta($rutaInput);
    $resultado = operar_fichero($rutaResuelta, $operacion, $numLinea, $numPrimeras, $error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>fichero5.php</title>
</head>
<body>
    <h1>5. fichero5.php</h1>
    <p>Operaciones con ficheros</p>

    <form action="fichero5.php" method="post">
        <p>
            <label for="ruta">Fichero (Ruta/nombre): *</label><br>
            <input type="text" id="ruta" name="ruta" size="45" value="<?= htmlspecialchars($rutaInput, ENT_QUOTES, "UTF-8") ?>" placeholder="c:\wamp\www\test.php">
        </p>

        <p>Operaciones:</p>
        <label>
            <input type="radio" name="operacion" value="todo" <?= $operacion === "todo" ? "checked" : "" ?>>
            Mostrar fichero
        </label><br>

        <label>
            <input type="radio" name="operacion" value="linea" <?= $operacion === "linea" ? "checked" : "" ?>>
            Mostrar línea
        </label>
        <input type="number" name="num_linea" min="1" value="<?= $numLinea ?>"><br>

        <label>
            <input type="radio" name="operacion" value="primeras" <?= $operacion === "primeras" ? "checked" : "" ?>>
            Mostrar N primeras líneas
        </label>
        <input type="number" name="num_primeras" min="1" value="<?= $numPrimeras ?>"><br><br>

        <button type="submit">Ejecutar operación</button>
        <a href="fichero5.php">Borrar</a>
    </form>

    <?php if ($enviado) { ?>
        <h2>Contenido del fichero</h2>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php } else { ?>
            <ul>
                <?php foreach ($resultado as $linea) { ?>
                    <li><?= htmlspecialchars($linea, ENT_QUOTES, "UTF-8") ?></li>
                <?php } ?>
            </ul>
        <?php } ?>
    <?php } ?>
</body>
</html>