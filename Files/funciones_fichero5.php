<?php

function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
    $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
    file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
    trigger_error($mensaje, $tipo);
}

function preparar_ruta($ruta) {
    $ruta = trim($ruta);
    if ($ruta === "") {
        return "";
    }

    if (file_exists($ruta)) {
        return $ruta;
    }

    if ($ruta[0] === "/" || $ruta[0] === "\\" || (strlen($ruta) > 1 && $ruta[1] === ":")) {
        return $ruta;
    }

    return __DIR__ . "/" . $ruta;
}

function operar_fichero($ruta, $operacion, $numLinea, $numPrimeras, &$error) {
    $lineas = array();
    $error = "";

    if ($ruta === "") {
        $error = "Debes indicar la ruta o nombre del fichero.";
        registrar_error($error, E_USER_NOTICE);
        return $lineas;
    }

    if (!file_exists($ruta) || !is_readable($ruta) || is_dir($ruta)) {
        $error = "El fichero no existe o no se puede leer: " . $ruta;
        registrar_error($error, E_USER_WARNING);
        return $lineas;
    }

    $fichero = @fopen($ruta, "r");
    if ($fichero === false) {
        $error = "No se pudo abrir el fichero para lectura.";
        registrar_error($error, E_USER_WARNING);
        return $lineas;
    }

    $contador = 0;

    while (($linea = fgets($fichero)) !== false) {
        $contador++;
        $linea = rtrim($linea, "\r\n");

        if ($operacion === "todo") {
            $lineas[] = "Línea " . $contador . ": " . $linea;
        } elseif ($operacion === "linea") {
            if ($contador === $numLinea) {
                $lineas[] = "Línea " . $contador . ": " . $linea;
                break;
            }
        } elseif ($operacion === "primeras") {
            if ($contador <= $numPrimeras) {
                $lineas[] = "Línea " . $contador . ": " . $linea;
            } else {
                break;
            }
        }
    }

    fclose($fichero);

    if ($operacion === "linea" && count($lineas) === 0) {
        $error = "La línea " . $numLinea . " no existe en el fichero.";
        registrar_error($error, E_USER_NOTICE);
    }

    return $lineas;
}