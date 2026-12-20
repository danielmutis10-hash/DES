<?php
include "funciones_fichero4.php";

    $mostrar = isset($_GET["mostrar"]) || $_SERVER["REQUEST_METHOD"] === "POST";
    $alumnos = array();
    $error = "";

    if ($mostrar) {
        $ruta = __DIR__ . "/alumnos2.txt";
        $alumnos = leer_alumnos_delimitados($ruta, $error);
    }
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>fichero4.php</title>
</head>
<body>
    <h1>4. fichero4.php</h1>
    <p>Mostrar el contenido del fichero alumnos2.txt en una tabla HTML.</p>

    <form action="fichero4.php" method="get">
        <button type="submit" name="mostrar" value="1">Mostrar datos del fichero alumnos2.txt</button>
    </form>

    <?php if ($mostrar) { ?>
        <h2>Listado de alumnos</h2>

        <?php if ($error !== "") { ?>
            <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
        <?php } else { ?>
            <table border="1" cellpadding="6" cellspacing="0">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido 1</th>
                        <th>Apellido 2</th>
                        <th>Fecha</th>
                        <th>Localidad</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($alumnos as $alumno) { ?>
                        <tr>
                            <td><?= htmlspecialchars($alumno["nombre"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($alumno["apellido1"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($alumno["apellido2"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($alumno["fecna"], ENT_QUOTES, "UTF-8") ?></td>
                            <td><?= htmlspecialchars($alumno["localidad"], ENT_QUOTES, "UTF-8") ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        <?php } ?>
    <?php } ?>
</body>
</html>