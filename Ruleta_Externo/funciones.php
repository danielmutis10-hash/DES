<?php

function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
    $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
    file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
    trigger_error($mensaje, $tipo);
}

// Limpia entradas de formulario
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, "UTF-8");
    return $data;
}

// Calcula si es mayor de edad (>= 18 años) a partir de la fecha YYYY-MM-DD
function es_mayor_de_edad($fechaNacimiento) {
    if ($fechaNacimiento === "") {
        return false;
    }
    $nacimiento = new DateTime($fechaNacimiento);
    $hoy = new DateTime();
    $edad = $hoy->diff($nacimiento)->y;
    return $edad >= 18;
}

// Lee todos los jugadores registrados en ficheroReg.txt
function leer_registros($ruta = "ficheroReg.txt") {
    $jugadores = array();
    $rutaCompleta = __DIR__ . "/" . $ruta;

    if (!file_exists($rutaCompleta)) {
        return $jugadores;
    }

    $fichero = @fopen($rutaCompleta, "r");
    if ($fichero === false) {
        registrar_error("No se pudo abrir " . $ruta, E_USER_WARNING);
        return $jugadores;
    }

    while (($linea = fgets($fichero)) !== false) {
        $linea = rtrim($linea, "\r\n");
        if ($linea === "") {
            continue;
        }
        $campos = explode("##", $linea);
        if (count($campos) >= 7) {
            $jugadores[] = array(
                "dni"       => $campos[0],
                "nombre"    => $campos[1],
                "apellido1" => $campos[2],
                "apellido2" => $campos[3],
                "fecha"     => $campos[4],
                "alias"     => $campos[5],
                "saldo"     => (float)$campos[6],
            );
        }
    }

    fclose($fichero);
    return $jugadores;
}

// Añade un jugador a ficheroReg.txt comprobando las reglas del reto
function agregar_registro_delim($dni, $nombre, $ap1, $ap2, $fecha, $alias, $saldo, &$error) {
    $error = "";
    $jugadores = leer_registros("ficheroReg.txt");

    if (count($jugadores) >= 4) {
        $error = "No se pueden registrar más de 4 jugadores.";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    if (!es_mayor_de_edad($fecha)) {
        $error = "El jugador debe ser mayor de edad (18+ años).";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    if ((float)$saldo <= 10) {
        $error = "El saldo inicial debe ser superior a 10€.";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    foreach ($jugadores as $j) {
        if ($j["dni"] === $dni) {
            $error = "Ya existe un jugador registrado con ese DNI.";
            registrar_error($error, E_USER_NOTICE);
            return false;
        }
    }

    $fichero = __DIR__ . "/ficheroReg.txt";
    $linea = implode("##", array($dni, $nombre, $ap1, $ap2, $fecha, $alias, $saldo)) . PHP_EOL;

    $file = @fopen($fichero, "a");
    if ($file === false) {
        $error = "No se pudo abrir ficheroReg.txt para escritura.";
        registrar_error($error, E_USER_WARNING);
        return false;
    }

    fwrite($file, $linea);
    fclose($file);
    return true;
}

// Guarda las apuestas de un jugador en fichero_apuesta.txt
function generar_fichero_apuesta($dni, $alias, $array_apuestas, $saldo, &$error) {
    $error = "";

    if ($saldo <= 10) {
        $error = "El jugador no tiene saldo suficiente (> 10€) para apostar.";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    $coste = count($array_apuestas); // 1€ por cada apuesta
    if ($coste === 0) {
        $error = "Debes seleccionar al menos una apuesta.";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    if ($coste > $saldo) {
        $error = "No tienes saldo suficiente para realizar " . $coste . " apuestas.";
        registrar_error($error, E_USER_NOTICE);
        return false;
    }

    $archivo = @fopen(__DIR__ . "/fichero_apuesta.txt", "a");
    if ($archivo === false) {
        $error = "No se pudo abrir fichero_apuesta.txt.";
        registrar_error($error, E_USER_WARNING);
        return false;
    }

    $lineaApuestas = implode("$", $array_apuestas);
    $saldoTrasApostar = $saldo - $coste;
    $linea = $dni . "##" . $alias . "##" . $lineaApuestas . "##" . $saldoTrasApostar . PHP_EOL;

    fwrite($archivo, $linea);
    fclose($archivo);
    return true;
}

// Lee fichero_apuesta.txt y devuelve los jugadores que han apostado
function leer_apuestas($ruta = "fichero_apuesta.txt") {
    $jugadores = array();
    $rutaCompleta = __DIR__ . "/" . $ruta;

    if (!file_exists($rutaCompleta)) {
        return $jugadores;
    }

    $archivo = @fopen($rutaCompleta, "r");
    if ($archivo === false) {
        return $jugadores;
    }

    while (($linea = fgets($archivo)) !== false) {
        $linea = rtrim($linea, "\r\n");
        if ($linea === "") {
            continue;
        }
        $cachos = explode("##", $linea);
        if (count($cachos) >= 4) {
            $apuestas = trim($cachos[2]) === "" ? array() : explode("$", $cachos[2]);
            $jugadores[] = array(
                "dni"      => $cachos[0],
                "alias"    => $cachos[1],
                "apuestas" => $apuestas,
                "saldo"    => (float)$cachos[3],
            );
        }
    }

    fclose($archivo);
    return $jugadores;
}

function obtener_numero() {
    return random_int(0, 36);
}

// Devuelve color, paridad y falta/pasa de la bola en un solo array
function evaluar_bola($numero) {
    $rojos = array(1, 3, 5, 7, 9, 12, 14, 16, 18, 19, 21, 23, 25, 27, 30, 32, 34, 36);

    if ($numero === 0) {
        return array(
            "color" => "Verde",
            "tipo"  => "",
            "pf"    => "",
        );
    }

    return array(
        "color" => in_array($numero, $rojos, true) ? "Rojo" : "Negro",
        "tipo"  => ($numero % 2 === 0) ? "Par" : "Impar",
        "pf"    => ($numero <= 18) ? "Falta" : "Pasa",
    );
}

function calcular_premio($apuestas, $numero, $bolaInfo) {
    $incremento = 0;

    foreach ($apuestas as $apuesta) {
        $apuesta = trim($apuesta);
        if ($apuesta === "") {
            continue;
        }

        if (is_numeric($apuesta)) {
            if ((int)$apuesta === $numero) {
                $incremento += 36;
            }
        } else {
            $apuestaLower = strtolower($apuesta);
            if (
                $apuestaLower === strtolower($bolaInfo["color"]) ||
                $apuestaLower === strtolower($bolaInfo["tipo"]) ||
                $apuestaLower === strtolower($bolaInfo["pf"])
            ) {
                $incremento += 2;
            }
        }
    }

    return $incremento;
}

function calcular_resultados($apuestasJugadores, $bola, $bolaInfo) {
    $resultados = array();

    foreach ($apuestasJugadores as $j) {
        $incremento = calcular_premio($j["apuestas"], $bola, $bolaInfo);
        $resultados[] = array(
            "dni"        => $j["dni"],
            "alias"      => $j["alias"],
            "incremento" => $incremento,
            "cartera"    => $j["saldo"] + $incremento,
        );
    }

    return $resultados;
}

// Guarda resultados.txt con el resumen de la ronda
function guardar_resultados($resultados, $ruta = "resultados.txt") {
    $archivo = @fopen(__DIR__ . "/" . $ruta, "w");
    if ($archivo === false) {
        return false;
    }

    foreach ($resultados as $r) {
        $linea = implode("##", array($r["dni"], $r["alias"], $r["incremento"], $r["cartera"])) . PHP_EOL;
        fwrite($archivo, $linea);
    }

    fclose($archivo);
    return true;
}

// Actualiza los saldos de ficheroReg.txt tras girar la ruleta
function actualizar_saldos_registro($resultados) {
    $registros = leer_registros("ficheroReg.txt");
    $saldosPorDni = array();

    foreach ($resultados as $r) {
        $saldosPorDni[$r["dni"]] = $r["cartera"];
    }

    $archivo = @fopen(__DIR__ . "/ficheroReg.txt", "w");
    if ($archivo === false) {
        registrar_error("No se pudo actualizar ficheroReg.txt", E_USER_WARNING);
        return false;
    }

    foreach ($registros as $j) {
        if (isset($saldosPorDni[$j["dni"]])) {
            $j["saldo"] = $saldosPorDni[$j["dni"]];
        }
        $linea = implode("##", array(
            $j["dni"],
            $j["nombre"],
            $j["apellido1"],
            $j["apellido2"],
            $j["fecha"],
            $j["alias"],
            $j["saldo"],
        )) . PHP_EOL;
        fwrite($archivo, $linea);
    }

    fclose($archivo);
    return true;
}