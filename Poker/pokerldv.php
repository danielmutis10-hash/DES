<?php
include "Pokerldv_fun.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: pokerldv.html");
    exit;
}

$boteRaw = trim($_POST["bote"] ?? "");
$jugadoresRaw = isset($_POST["jugadores"]) && is_array($_POST["jugadores"])
    ? $_POST["jugadores"]
    : array();

$jugadores = array();
foreach ($jugadoresRaw as $nombre) {
    $jugadores[] = limpiar_texto($nombre);
}

$error = "";
$partida = null;

try {
    validar_partida($jugadores, $boteRaw);
    $bote = (float)$boteRaw;
    $manos = repartir_cartas($jugadores);
    $partida = resolver_partida($manos, $bote);
} catch (Exception $e) {
    $error = $e->getMessage();
    registrar_error($error, E_USER_WARNING);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultados Poker LDV</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="container py-4">
    <h1 class="mb-4">Resultado - Poker Leonardo</h1>

    <?php if ($error !== "") { ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
        <a href="pokerldv.html" class="btn btn-primary">Volver al formulario</a>
    <?php } else { ?>
        <p><strong>Bote inicial:</strong> <?= number_format((float)$boteRaw, 2, ",", ".") ?>€</p>

        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Jugador</th>
                    <th>Cartas</th>
                    <th>Jugada</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($partida["jugadores"] as $j) { ?>
                    <tr>
                        <td><strong><?= $j["nombre"] ?></strong></td>
                        <td>
                            <?php foreach ($j["cartas"] as $carta) {
                                $rutaImg = __DIR__ . "/" . $carta["imagen"];
                            ?>
                                <?php if (file_exists($rutaImg)) { ?>
                                    <img src="<?= htmlspecialchars($carta["imagen"], ENT_QUOTES, "UTF-8") ?>" alt="<?= htmlspecialchars($carta["codigo"], ENT_QUOTES, "UTF-8") ?>" width="65" class="me-1">
                                <?php } else { ?>
                                    <span class="badge bg-secondary me-1"><?= htmlspecialchars($carta["codigo"], ENT_QUOTES, "UTF-8") ?></span>
                                <?php } ?>
                            <?php } ?>
                        </td>
                        <td><?= htmlspecialchars($j["jugada"], ENT_QUOTES, "UTF-8") ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <h2 class="mt-4">Ganadores y reparto</h2>
        <?php if (count($partida["ganadores"]) === 0) { ?>
            <p>No hay ganadores con jugada válida (pareja o superior) en esta ronda. No se reparte bote.</p>
        <?php } else { ?>
            <p><strong>Ganador/es:</strong> <?= htmlspecialchars(implode(", ", $partida["ganadores"]), ENT_QUOTES, "UTF-8") ?></p>
            <?php if ($partida["porcentaje"] === 0) { ?>
                <p>La jugada ganadora es <strong>Pareja</strong>: no se reparte ningún premio.</p>
            <?php } else { ?>
                <p>
                    Se reparte el <strong><?= $partida["porcentaje"] ?>%</strong> del bote:
                    <strong><?= number_format($partida["premio_por_ganador"], 2, ",", ".") ?>€</strong> por ganador.
                </p>
            <?php } ?>
        <?php } ?>

        <a href="pokerldv.html" class="btn btn-secondary mt-3">Nueva partida</a>
    <?php } ?>
</body>
</html>