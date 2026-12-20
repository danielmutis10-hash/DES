<?php
include "funciones_fichero6.php";

$rutaInput = trim($_POST["ruta"] ?? "");
$datos = array();
$error = "";
$enviado = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $enviado = true;
    $rutaResuelta = preparar_ruta($rutaInput);
    $datos = obtener_datos_fichero($rutaResuelta, $error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>fichero6.php</title>
</head>
<body>
    <h1>6. fichero6.php</h1>
    <p>Mostrar datos de un fichero</p>

    <form action="fichero6.php" method="post">
        <p>
            <label for="ruta">Fichero (Ruta/nombre): *</label><br>
            <input type="text" id="ruta" name="ruta" size="45" value="<?= htmlspecialchars($rutaInput, ENT_QUOTES, "UTF-8") ?>" placeholder="c:\wamp\www\test.php">
        </p>

        <button type="submit">Ver datos fichero</button>
        <a href="fichero6.php">Borrar</a>
    </form>

    <?php if ($enviado) { ?>
        <h2>Datos del fichero</h2>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php } else { ?>
            <p><strong>Nombre:</strong> <?= htmlspecialchars($datos["nombre"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Ruta:</strong> <?= htmlspecialchars($datos["ruta"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Tamaño:</strong> <?= htmlspecialchars($datos["tamano"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Último acceso:</strong> <?= htmlspecialchars($datos["acceso"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Última modificación:</strong> <?= htmlspecialchars($datos["modificacion"], ENT_QUOTES, "UTF-8") ?></p>
            <p><strong>Tipo:</strong> <?= htmlspecialchars($datos["tipo"], ENT_QUOTES, "UTF-8") ?></p>
        <?php } ?>
    <?php } ?>
</body>
</html>