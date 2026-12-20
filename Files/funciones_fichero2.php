<?php

    function registrar_error(string $mensaje, int $tipo = E_USER_WARNING, string $archivoLog = "errores.log"): void {
        $linea = "[" . date("Y-m-d H:i:s") . "] ({$tipo}) {$mensaje}" . PHP_EOL;
        file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
        trigger_error($mensaje, $tipo);
    }

    function guardar_datos($nombre, $apellido1, $apellido2, $fechaFormateada, $localidad){
        //Construir una sola linea
        $linea = convertir($nombre);
        $linea .= convertir($apellido1);
        $linea .= convertir($apellido2);
        $linea .= convertir($fechaFormateada);
        $linea .= trim((string)$localidad);

        //Añadir salto de linea al final de la fila
        $linea .= PHP_EOL;

        //Abrir el fichero en modo append y crea si no existe
        $fichero = @fopen("alumnos2.txt", "a");

        if($fichero === false){
            registrar_error("No se pudo abrir alumnos2.txt", E_USER_WARNING);
            return false;
        }

        //variable para determinar si escribio para luego comprobar
        $escrito = @fwrite($fichero, $linea);
        fclose($fichero);

        if($escrito === false){
            registrar_error("Error al escribir en alumnos2.txt", E_USER_WARNING);
            return false;
        }

        
        return true;

    }

    function convertir($texto) {
        //Limpia extremos y convierte a string
        $texto = trim((string)$texto);

        //devuelve y rellena con ## a la derecha
        return $texto . "##";
    }

    function formatear_fecha($fecna){
        $fecha = DateTime::createFromFormat("Y-m-d", $fecna);

        if( $fecha === false){
            return false;
        }

        return $fecha->format("d/m/Y");
    }

?>