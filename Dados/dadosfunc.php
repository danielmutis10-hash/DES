<?php

    // Registra errores en un fichero de log y lanza el aviso estándar de PHP
    function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
        $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
        file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
        trigger_error($mensaje, $tipo);
    }

    // Limpia el texto
    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

// Valida que haya exactamente 4 jugadores con nombre y entre 1 y 10 dados.
    function validar_datos($jugadores, $numDados) {
        if (count($jugadores) !== 5) {
            throw new Exception("Deben participar exactamente 5 jugadores.");
        }

        //Excepción de dados con decimales
        if (!is_numeric($numDados) || (int)$numDados != $numDados) {
            throw new Exception("El número de dados debe ser un número entero.");
        }

        //Si los dados se pasan con menos de 1 o más de 10, excepción
        $numDados = (int)$numDados;
        if ($numDados < 1 || $numDados > 10) {
            throw new Exception("El número de dados debe estar entre 1 y 10.");
        }
    }

// Genera una tirada aleatoria de los dados 
function tirada($numDados) {
    $dados = array(); 
    
    //Los dados solo tienen 6 valores
    for ($i = 0; $i < $numDados; $i++) {
        $dados[] = random_int(1, 6);
    }

    return $dados;
}

// Calcula la puntuación de una tirada con la banca:
function calcular_puntuacion_banca($dados) {
    $cantidad = count($dados); //suma la cantidad de dados

    if ($cantidad >= 2 && count(array_unique($dados)) === 1) { //si todos los dados son iguales se suman 100 (solo banca)
        return 100;
    }

    return array_sum($dados);
}

function calcular_puntuacion_jugador($dados) {
    $suma = array_sum($dados);
    $cantidad = count($dados);

    // Si hay al menos 2 dados y todos tienen el mismo valor
    if ($cantidad >= 2 && count(array_unique($dados)) === 1) {
        return $suma * $cantidad;
    }

    return $suma;
}

// Simula la ronda completa para los 4 jugadores y la banca
function jugar_ronda($nombresJugadores, $numDados) {
    $resultados = array();

    foreach ($nombresJugadores as $nombre) {
        $dados = tirada($numDados);

        if($nombre == "BANCA"){
            $puntos = calcular_puntuacion_banca($dados);
        } else{
            $puntos = calcular_puntuacion_jugador($dados);
        }

        //Se guarda en un array la información de cada jugador
        $resultados[] = array(
            "nombre" => $nombre,
            "dados"  => $dados,
            "puntos" => $puntos,
        );
    }

    return $resultados;
}

// Devuelve un array con los ganadores
function obtener_ganadores($resultados) {
    $maxPuntos = 0;

    foreach ($resultados as $r) {
        if ($r["puntos"] > $maxPuntos) {
            $maxPuntos = $r["puntos"];
        }
    }

    $ganadores = array();
    foreach ($resultados as $r) {
        if ($r["puntos"] === $maxPuntos) {
            $ganadores[] = $r["nombre"];
        }
    }

    return $ganadores;
}


/* Guarda el resultado ordenado en apuestas.txt
 NombreJugador#PuntosObtenidos#dado1#dado2#dadoN */
function guardar_apuestas_txt($resultados, $ruta = "apuestas.txt") {
    $rutaCompleta = __DIR__ . "/" . $ruta;
    $archivo = @fopen($rutaCompleta, "w");

    if ($archivo === false) {
        registrar_error("No se pudo abrir o crear apuestas.txt para escritura.", E_USER_WARNING);
        return false;
    }

    foreach ($resultados as $r) {
        $linea = $r["nombre"] . "#" . $r["puntos"] . "#" . implode("#", $r["dados"]) . PHP_EOL;
        fwrite($archivo, $linea);
    }

    fclose($archivo);
    return true;
}