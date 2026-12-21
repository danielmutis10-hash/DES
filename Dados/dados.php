<?php
include "dadosfunc.php";

$resultados = array();
$resultadosOrdenados = array();
$ganadores = array();
$error = "";


// Recogemos y limpiamos los datos
$nombresJugadores = array(
    test_input($_POST["jug1"] ?? ""),
    test_input($_POST["jug2"] ?? ""),
    test_input($_POST["jug3"] ?? ""),
    test_input($_POST["jug4"] ?? ""),
    "BANCA",
);

$numDadosRaw = trim($_POST["numdados"] ?? "");

try {
    // Validación mediante excepciones
    validar_datos($nombresJugadores, $numDadosRaw);
    $numDados = (int)$numDadosRaw;

    // Ejecutamos la tirada y calculamos puntuaciones
    $resultados = jugar_ronda($nombresJugadores, $numDados);

    // Obtenemos ganadores
    $ganadores = obtener_ganadores($resultados);

    guardar_apuestas_txt($resultados, "apuestas.txt");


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

    <?php if ($error !== "") { ?>
        <p style="color: red;"><strong>Error:</strong> <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <p><a href="dados.html">Volver al formulario</a></p>
    <?php } else { ?>
        <table border="1" cellspacing="2">
            <thead>
            </thead>
            <tbody border="2" cellspacing="0" align>
                <?php foreach ($resultados as $r) { ?>
                    <tr>
                        <td><strong><?= $r["nombre"] ?></strong></td>
                        <?php foreach ($r["dados"] as $dado) { ?>
                            <td align="center">
                                <img src="./images/<?= $dado ?>.PNG" width="40"></a>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <div class="resultados">
            <?php foreach ($resultados as $r) { ?>
                <p><?= $r["nombre"] ?> = <?= $r["puntos"] ?></p>
            <?php } ?>
        </div>
        
        <br></br>

        <div class="resultados-ganadores">
            <?php foreach ($ganadores as $g) { ?>
                <p><strong>Ganador:</strong> <?= $g ?></p>
            <?php } ?>
            <p><strong>Total jugadores ganadores:</strong> <?= count($ganadores) ?></p>
        </div>
    <?php } ?>
</body>
</html>