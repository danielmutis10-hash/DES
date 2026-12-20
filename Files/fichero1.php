<?php
    include "funciones_fichero1.php";

    $mensaje = "";
    $error = "";

    $nombre = "";
    $apellido1 = "";
    $apellido2 = "";
    $fecna = "";
    $localidad = "";

    

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        //comprueba primero
        $nombre = trim($_POST["nombre"] ?? "");
        $apellido1 = trim($_POST["apellido1"] ?? "");
        $apellido2 = trim($_POST["apellido2"] ?? "");
        $fecna = trim($_POST["fecna"] ?? "");
        $localidad = trim($_POST["localidad"] ?? "");

        //Si los campos están vacios arroja error
        if ($nombre === "" || $apellido1 === "" || $apellido2 === "" || $fecna === "" || $localidad === "") {
        $error = "Todos los campos son obligatorios.";

        } else {
            //formato nuevo de la fecha
            $fecnaFormateada = formatear_fecha($fecna);

            //comprueba fecha
            if($fecnaFormateada === false){
                $error = "La fecha de nacimiento no es valida";
            } else{
                //Funcion para guardar los datos ya registrados
                $ok = guardar_datos($nombre, $apellido1, $apellido2, $fecnaFormateada, $localidad);

                if($ok){

                    //mensaje
                    $mensaje = "Alumno guardado correctamente en Alumno1.txt";

                    //Limpiar campos nuevamente
                    $nombre = $apellido1 = $apellido2 = $fecna = $localidad = "";

                } else{
                    $error = "No se pudo escribir en Alumnos1.txt";
                } 
            }
        }  
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>fichero1.php</title>
</head>
<body>
    <h1>1. fichero1.php</h1>

    <?php if ($mensaje !== ""): ?>
        <p style="color: green;"><?= htmlspecialchars($mensaje, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <?php if ($error !== ""): ?>
        <p style="color: red;"><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
    <?php endif; ?>

    <form action="fichero1.php" method="post">
        <div>
            <label>Nombre: *
                <input type="text" name="nombre" maxlength="40" value="<?= htmlspecialchars($nombre, ENT_QUOTES, "UTF-8") ?>" required>
            </label>
        </div>
        <div>
            <label>Apellido 1: *
                <input type="text" name="apellido1" maxlength="41" value="<?= htmlspecialchars($apellido1, ENT_QUOTES, "UTF-8") ?>" required>
            </label>
        </div>
        <div>
            <label>Apellido 2: *
                <input type="text" name="apellido2" maxlength="42" value="<?= htmlspecialchars($apellido2, ENT_QUOTES, "UTF-8") ?>" required>
            </label>
        </div>
        <div>
            <label>Fecha Nacimiento: *
                <input type="date" name="fecna" value="<?= htmlspecialchars($fecna, ENT_QUOTES, "UTF-8") ?>" required>
            </label>
        </div>
        <div>
            <label>Localidad: *
                <input type="text" name="localidad" maxlength="27" value="<?= htmlspecialchars($localidad, ENT_QUOTES, "UTF-8") ?>" required>
            </label>
        </div>
        <button type="submit">Guardar alumno</button>
        <button type="reset">Limpiar</button>
    </form>
</body>
</html>