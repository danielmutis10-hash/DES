<?php
    function guardar_datos($nombre, $apellido1, $apellido2, $fechaFormateada, $localidad){
        //Construir una sola linea
        $linea = cortar_posicion($nombre, 40);
        $linea .= cortar_posicion($apellido1, 41);
        $linea .= cortar_posicion($apellido2, 42);
        $linea .= cortar_posicion($fechaFormateada, 10);
        $linea .= cortar_posicion($localidad, 27);

        //Añadir salto de linea al final de la fila
        $linea .= PHP_EOL;

        //Abrir el fichero en modo append y crea si no existe
        $fichero = fopen("alumnos1.txt", "a");

        if($fichero === false){
            return false;
        }

        //variable para determinar si escribio para luego comprobar
        $escrito = fwrite($fichero, $linea);
        fclose($fichero);

        //Mira que se adistinto de false
        return $escrito !== false;

    }

    function cortar_posicion($texto, $longitud) {
        //Limpia extremos y convierte a string
        $texto = trim((string)$texto);

        //corta por caracteres en caso de que haya tildes
        $cortado = mb_substr($texto, 0, $longitud, "UTF-8");

        //calcula espacios faltantes
        $faltan = $longitud - mb_strlen($cortado, "UTF-8");

        //devulve y rellena a la derecha con espacios
        return $texto . str_repeat(" ", max(0, $faltan));
    }

    function formatear_fecha($fecna){
        $fecha = DateTime::createFromFormat("Y-m-d", $fecna);

        if( $fecha === false){
            return false;
        }

        return $fecha->format("d/m/Y");
    }

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>