<?php

// Registra errores en un fichero de log y lanza el aviso estándar de PHP
function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
    $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
    file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
    trigger_error($mensaje, $tipo);
}

// Limpia el texto recibido desde el formulario HTML
function limpiar_entrada($dato) {
    return htmlspecialchars(trim(stripslashes($dato)), ENT_QUOTES, "UTF-8");
}

// Valida que haya exactamente 4 jugadores con nombre y entre 1 y 10 dados.
// Lanza Exception si no se cumple algún requisito.
function validar_datos_juego($jugadores, $numDados) {
    if (count($jugadores) !== 4) {
        throw new Exception("Deben participar exactamente 4 jugadores.");
    }

    for ($i = 0; $i < count($jugadores); $i++) {
        if ($jugadores[$i] === "") {
            throw new Exception("El nombre del Jugador " . ($i + 1) . " no puede estar vacío.");
        }
    }

    if (!is_numeric($numDados) || (int)$numDados != $numDados) {
        throw new Exception("El número de dados debe ser un número entero.");
    }

    $numDados = (int)$numDados;
    if ($numDados < 1 || $numDados > 10) {
        throw new Exception("El número de dados debe estar entre 1 y 10.");
    }
}

// Genera una tirada aleatoria de N dados (valores del 1 al 6)
function generar_tirada($numDados) {
    $dados = array();
    for ($i = 0; $i < $numDados; $i++) {
        $dados[] = random_int(1, 6);
    }
    return $dados;
}

// Calcula la puntuación de una tirada:
// - Si hay 2 o más dados y todos son iguales -> 100 puntos.
// - En caso contrario -> suma de todos los dados.
function calcular_puntuacion($dados) {
    $cantidad = count($dados);

    if ($cantidad >= 2 && count(array_unique($dados)) === 1) {
        return 100;
    }

    return array_sum($dados);
}

// Simula la ronda completa para los 4 jugadores.
// Estructura de cada elemento: ['nombre' => ..., 'dados' => [...], 'puntos' => ...]
function jugar_ronda($nombresJugadores, $numDados) {
    $resultados = array();

    foreach ($nombresJugadores as $nombre) {
        $dados = generar_tirada($numDados);
        $puntos = calcular_puntuacion($dados);

        $resultados[] = array(
            "nombre" => $nombre,
            "dados"  => $dados,
            "puntos" => $puntos,
        );
    }

    return $resultados;
}

// Devuelve un array con los ganadores (puede haber empate)
function obtener_ganadores($resultados) {
    $maxPuntos = -1;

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

// Ordena los resultados de mayor a menor puntuación
function ordenar_resultados_desc($resultados) {
    usort($resultados, function ($a, $b) {
        return $b["puntos"] - $a["puntos"];
    });
    return $resultados;
}

// Guarda el resultado ordenado en apuestas.txt con formato:
// NombreJugador#PuntosObtenidos#dado1#dado2#...
function guardar_apuestas_txt($resultadosOrdenados, $ruta = "apuestas.txt") {
    $rutaCompleta = __DIR__ . "/" . $ruta;
    $archivo = @fopen($rutaCompleta, "w");

    if ($archivo === false) {
        registrar_error("No se pudo abrir o crear apuestas.txt para escritura.", E_USER_WARNING);
        return false;
    }

    foreach ($resultadosOrdenados as $r) {
        $linea = $r["nombre"] . "#" . $r["puntos"] . "#" . implode("#", $r["dados"]) . PHP_EOL;
        fwrite($archivo, $linea);
    }

    fclose($archivo);
    return true;
}