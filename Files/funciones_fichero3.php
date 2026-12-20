<?php

    function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log"): void {
        $linea = "[" . date("Y-m-d H:i:s") . "] ({$tipo}) {$mensaje}" . PHP_EOL;
        file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
        trigger_error($mensaje, $tipo);
    }

    function leer_alumnos($ruta, &$error){
        $alumnos = array();
        $error = "";

        if(!file_exists($ruta) || !is_readable($ruta)){
            $error = "No existe o no se puede leer alumnos1.txt";
            registrar_error($error, E_USER_WARNING);
            return $alumnos;
        }

        $fichero = @fopen($ruta, "r");

        if($fichero === false){
            $error = "No se pudo abrir el fichero";
            registrar_error($error, E_USER_WARNING);
            return $alumnos;
        }

        while(($linea = fgets($fichero)) !== false){
            $linea = rtrim($linea, "\r\n");

            if($linea === ""){
                continue;
            }

            $alumnos[] = [
                "nombre" => trim(mb_substr($linea, 0, 40, "UTF-8")),
                "apellido1" => trim(mb_substr($linea, 40, 41, "UTF-8")),
                "apellido2" => trim(mb_substr($linea, 81, 42, "UTF-8")),
                "fecna"     => trim(mb_substr($linea, 123, 10, "UTF-8")),
                "localidad" => trim(mb_substr($linea, 133, 27, "UTF-8")),
            ];
        }

        fclose($fichero);
        return $alumnos;
    }


?>