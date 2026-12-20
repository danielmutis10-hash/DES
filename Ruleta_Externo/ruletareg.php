<?php
include "funciones.php";

$mensajeOk = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $dni    = test_input($_POST["dniReg"] ?? "");
    $nombre = test_input($_POST["nomReg"] ?? "");
    $ap1    = test_input($_POST["ap1Reg"] ?? "");
    $ap2    = test_input($_POST["ap2Reg"] ?? "");
    $fecha  = test_input($_POST["fechaReg"] ?? "");
    $alias  = test_input($_POST["aliasReg"] ?? "");
    $saldo  = test_input($_POST["saldoReg"] ?? "250");

    if (agregar_registro_delim($dni, $nombre, $ap1, $ap2, $fecha, $alias, $saldo, $error)) {
        $mensajeOk = "Jugador registrado correctamente.";
    }
}

$jugadores = leer_registros("ficheroReg.txt");
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Ruleta LDV - Registro</title>
    <link rel="stylesheet" href="ruletareg.css">
</head>
<body>
    <header class="cabecera">
        <h1>Ruleta LDV</h1>
        <p>Registro de jugadores · Desarrollo Web en Entorno Servidor</p>
    </header>

    <main class="contenedor">
        <section class="tarjeta">
            <h2>Nuevo jugador</h2>

            <?php if ($error !== "") { ?>
                <p class="msg-error"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
            <?php } ?>
            <?php if ($mensajeOk !== "") { ?>
                <p class="msg-ok"><?= htmlspecialchars($mensajeOk, ENT_QUOTES, "UTF-8") ?></p>
            <?php } ?>

            <form action="<?= htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8") ?>" method="post">
                <div class="grid">
                    <div>
                        <label>DNI *</label>
                        <input type="text" name="dniReg" placeholder="12345678Z" required>
                    </div>
                    <div>
                        <label>Nombre *</label>
                        <input type="text" name="nomReg" required>
                    </div>
                    <div>
                        <label>Primer apellido *</label>
                        <input type="text" name="ap1Reg" required>
                    </div>
                    <div>
                        <label>Segundo apellido *</label>
                        <input type="text" name="ap2Reg" required>
                    </div>
                    <div>
                        <label>Fecha de nacimiento *</label>
                        <input type="date" name="fechaReg" required>
                    </div>
                    <div>
                        <label>Alias *</label>
                        <input type="text" name="aliasReg" placeholder="Nombre para las apuestas" required>
                    </div>
                    <div>
                        <label>Saldo inicial (€) *</label>
                        <input type="number" name="saldoReg" value="250" min="11" required>
                    </div>
                </div>

                <div class="acciones">
                    <button type="submit" class="btn-primario">Registrar jugador</button>
                    <button type="reset" class="btn-secundario">Limpiar formulario</button>
                    <a href="ruletaldv.php" class="btn-secundario">Ir a apuestas</a>
                </div>
            </form>
        </section>

        <?php if (count($jugadores) > 0) { ?>
            <section class="tarjeta">
                <h2>Jugadores registrados (<?= count($jugadores) ?>/4)</h2>
                <table>
                    <thead>
                        <tr>
                            <th>DNI</th>
                            <th>Alias</th>
                            <th>Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($jugadores as $j) { ?>
                            <tr>
                                <td><?= htmlspecialchars($j["dni"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($j["alias"], ENT_QUOTES, "UTF-8") ?></td>
                                <td><?= htmlspecialchars($j["saldo"], ENT_QUOTES, "UTF-8") ?>€</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </section>
        <?php } ?>
    </main>
</body>
</html>