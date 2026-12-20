<?php
include "funciones_dados.php";

$resultados = array();
$resultadosOrdenados = array();
$ganadores = array();
$error = "";

// Si se entra directamente sin enviar el formulario, redirigimos a ex1dados.html
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ex1dados.html");
    exit;
}

// Recogemos y limpiamos los datos
$nombresJugadores = array(
    limpiar_entrada($_POST["jug1"] ?? ""),
    limpiar_entrada($_POST["jug2"] ?? ""),
    limpiar_entrada($_POST["jug3"] ?? ""),
    limpiar_entrada($_POST["jug4"] ?? ""),
);

$numDadosRaw = trim($_POST["numdados"] ?? "");

try {
    // Validación mediante excepciones
    validar_datos_juego($nombresJugadores, $numDadosRaw);
    $numDados = (int)$numDadosRaw;

    // Ejecutamos la tirada y calculamos puntuaciones
    $resultados = jugar_ronda($nombresJugadores, $numDados);

    // Obtenemos ganadores (uno o varios si hay empate)
    $ganadores = obtener_ganadores($resultados);

    // Ordenamos de mayor a menor y guardamos en apuestas.txt
    $resultadosOrdenados = ordenar_resultados_desc($resultados);
    guardar_apuestas_txt($resultadosOrdenados, "apuestas.txt");
} catch (Exception $e) {
    $error = $e->getMessage();
    registrar_error($error, E_USER_WARNING);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado Juego de Dados</title>
</head>
<body>
    <h1>RESULTADO JUEGO DADOS</h1>
    <p><strong>Fecha:</strong> <?= date("d/m/Y H:i:s") ?></p>

    <?php if ($error !== "") { ?>
        <p style="color: red;"><strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <p><a href="ex1dados.html">Volver al formulario</a></p>
    <?php } else { ?>
        <table border="1" cellpadding="6" cellspacing="0">
            <thead>
                <tr>
                    <th>Jugador</th>
                    <th colspan="<?= (int)$numDadosRaw ?>">Dados obtenidos</th>
                    <th>Puntuación</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($resultados as $r) { ?>
                    <tr>
                        <td><strong><?= $r["nombre"] ?></strong></td>
                        <?php foreach ($r["dados"] as $dado) { ?>
                            <td align="center"><?= $dado ?></td>
                        <?php } ?>
                        <td align="center"><strong><?= $r["puntos"] ?></strong></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <h2>Puntuaciones</h2>
        <ul>
            <?php foreach ($resultados as $r) { ?>
                <li><?= $r["nombre"] ?> = <?= $r["puntos"] ?></li>
            <?php } ?>
        </ul>

        <h2>Ganadores</h2>
        <?php foreach ($ganadores as $g) { ?>
            <p><strong>Ganador:</strong> <?= $g ?></p>
        <?php } ?>
        <p><strong>Total jugadores ganadores:</strong> <?= count($ganadores) ?></p>

        <p>Se ha generado el fichero <strong>apuestas.txt</strong> ordenado de mayor a menor puntuación.</p>
        <p><a href="ex1dados.html">Volver a jugar</a></p>
    <?php } ?>
</body>
</html>