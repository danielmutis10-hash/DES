<?php
include "funciones.php";

$registros = leer_registros("ficheroReg.txt");
$error = "";
$mensajeOk = "";

$bola = null;
$bolaInfo = array();
$resultados = array();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    // Guardar apuesta de un jugador
    if ($accion === "apostar") {
        $dniElegido = $_POST["dni"] ?? "";
        $jugadorActual = null;

        foreach ($registros as $j) {
            if ($j["dni"] === $dniElegido) {
                $jugadorActual = $j;
                break;
            }
        }

        if ($jugadorActual === null) {
            $error = "Debes seleccionar un jugador registrado.";
        } else {
            $apuestas = array();

            if (isset($_POST["numeros"]) && is_array($_POST["numeros"])) {
                foreach ($_POST["numeros"] as $num) {
                    $apuestas[] = $num;
                }
            }
            if (isset($_POST["paridad"]) && $_POST["paridad"] !== "") {
                $apuestas[] = $_POST["paridad"];
            }
            if (isset($_POST["mitad"]) && $_POST["mitad"] !== "") {
                $apuestas[] = $_POST["mitad"];
            }
            if (isset($_POST["color"]) && $_POST["color"] !== "") {
                $apuestas[] = $_POST["color"];
            }

            if (generar_fichero_apuesta($jugadorActual["dni"], $jugadorActual["alias"], $apuestas, $jugadorActual["saldo"], $error)) {
                $mensajeOk = "Apuesta guardada para " . $jugadorActual["alias"] . ".";
            }
        }
    }

    // Girar la ruleta, calcular premios y actualizar saldos
    if ($accion === "girar") {
        $apuestasRonda = leer_apuestas("fichero_apuesta.txt");

        if (count($apuestasRonda) === 0) {
            $error = "No hay apuestas registradas para girar la ruleta.";
        } else {
            $bola = obtener_numero();
            $bolaInfo = evaluar_bola($bola);
            $resultados = calcular_resultados($apuestasRonda, $bola, $bolaInfo);

            guardar_resultados($resultados, "resultados.txt");
            actualizar_saldos_registro($resultados);

            // Vaciamos fichero_apuesta.txt para la siguiente ronda
            file_put_contents(__DIR__ . "/fichero_apuesta.txt", "");
            $registros = leer_registros("ficheroReg.txt");
        }
    }
}

$apuestasRonda = leer_apuestas("fichero_apuesta.txt");
$rojos = array(1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ruleta LDV - Apuestas</title>
    <link rel="stylesheet" href="ruletaldv.css">
</head>
<body>
    <header class="cabecera">
        <h1>Ruleta LDV</h1>
        <p>Selecciona los números y las opciones de apuesta (1€ por apuesta).</p>
    </header>

    <main class="contenedor">
        <?php if ($error !== "") { ?>
            <p class="msg-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php } ?>
        <?php if ($mensajeOk !== "") { ?>
            <p class="msg-ok"><?= htmlspecialchars($mensajeOk, ENT_QUOTES, "UTF-8") ?></p>
        <?php } ?>

        <section class="tarjeta">
            <h2>1. Realizar apuesta</h2>
            <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>">
                <input type="hidden" name="accion" value="apostar">

                <p>
                    <label><strong>Jugador:</strong></label>
                    <select name="dni" required>
                        <option value="">-- Selecciona un jugador --</option>
                        <?php foreach ($registros as $j) { ?>
                            <option value="<?= htmlspecialchars($j["dni"], ENT_QUOTES, "UTF-8") ?>">
                                <?= htmlspecialchars($j["alias"], ENT_QUOTES, "UTF-8") ?> (<?= $j["saldo"] ?>€)
                            </option>
                        <?php } ?>
                    </select>
                </p>

                <h3>Apuesta a números (0 al 36)</h3>
                <div class="tapete">
                    <label class="casilla verde">
                        <input type="checkbox" name="numeros[]" value="0"> 0
                    </label>
                    <?php for ($i = 1; $i <= 36; $i++) {
                        $claseColor = in_array($i, $rojos, true) ? "rojo" : "negro";
                    ?>
                        <label class="casilla <?= $claseColor ?>">
                            <input type="checkbox" name="numeros[]" value="<?= $i ?>"> <?= $i ?>
                        </label>
                    <?php } ?>
                </div>

                <h3>Apuestas exteriores</h3>
                <div class="exteriores">
                    <div>
                        <strong>Par / Impar</strong><br>
                        <label><input type="radio" name="paridad" value="Par"> Par</label>
                        <label><input type="radio" name="paridad" value="Impar"> Impar</label>
                    </div>
                    <div>
                        <strong>Falta / Pasa</strong><br>
                        <label><input type="radio" name="mitad" value="Falta"> Falta (1-18)</label>
                        <label><input type="radio" name="mitad" value="Pasa"> Pasa (19-36)</label>
                    </div>
                    <div>
                        <strong>Rojo / Negro</strong><br>
                        <label><input type="radio" name="color" value="Rojo"> Rojo</label>
                        <label><input type="radio" name="color" value="Negro"> Negro</label>
                    </div>
                </div>

                <div class="acciones">
                    <button type="submit" class="btn-primario">Enviar apuestas</button>
                    <button type="reset" class="btn-secundario">Limpiar selección</button>
                    <a href="ruletareg.php" class="btn-secundario">Volver a registro</a>
                </div>
            </form>
        </section>

        <section class="tarjeta">
            <h2>Jugadores y apuestas realizadas</h2>
            <?php if (count($apuestasRonda) === 0) { ?>
                <p>Todavía no hay apuestas para esta ronda.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>Alias</th>
                            <th>Saldo tras apostar</th>
                            <th>Apuestas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($apuestasRonda as $a) { ?>
                            <tr>
                                <td><?= htmlspecialchars($a["alias"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= $a["saldo"] ?>€</td>
                                <td>[<?= htmlspecialchars(implode("-", $a["apuestas"]), ENT_QUOTES, "UTF-8") ?>]</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <form method="post" action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>" class="acciones">
                    <input type="hidden" name="accion" value="girar">
                    <button type="submit" class="btn-primario">► Jugar · Girar ruleta</button>
                </form>
            <?php } ?>
        </section>

        <?php if ($bola !== null) { ?>
            <section class="tarjeta">
                <h2>BOLA: <?= $bola ?> <?= $bolaInfo["color"] ?> <?= $bolaInfo["tipo"] ?> <?= $bolaInfo["pf"] ?></h2>
                <h3>Resultados</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Alias</th>
                            <th>Premio / Saldo final</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($resultados as $r) { ?>
                            <tr>
                                <td><?= htmlspecialchars($r["alias"], ENT_QUOTES, "UTF-8") ?></td>
                                <td>+<?= $r["incremento"] ?>€ = <?= $r["cartera"] ?>€</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        <?php } ?>
    </main>
</body>
</html>