<?php

    function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
        $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
        file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
        trigger_error($mensaje, $tipo);
    }

    function leer_alumnos_delimitados($ruta, &$error) {
        $alumnos = array();
        $error = "";

        if (!file_exists($ruta) || !is_readable($ruta)) {
            $error = "No existe o no se puede leer alumnos2.txt";
            registrar_error($error, E_USER_WARNING);
            return $alumnos;
        }

        $fichero = @fopen($ruta, "r");
        if ($fichero === false) {
            $error = "No se pudo abrir alumnos2.txt para lectura";
            registrar_error($error, E_USER_WARNING);
            return $alumnos;
        }

        while (($linea = fgets($fichero)) !== false) {
            $linea = rtrim($linea, "\r\n");

            if ($linea === "") {
                continue;
            }

            $cachos = explode("##", $linea);

            $alumnos[] = [
                "nombre"    => trim($cachos[0] ?? ""),
                "apellido1" => trim($cachos[1] ?? ""),
                "apellido2" => trim($cachos[2] ?? ""),
                "fecna"     => trim($cachos[3] ?? ""),
                "localidad" => trim($cachos[4] ?? ""),
            ];
        }

        fclose($fichero);
        return $alumnos;
    }

?>