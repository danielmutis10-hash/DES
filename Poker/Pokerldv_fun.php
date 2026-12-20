<?php

// Registra errores en errores.log y dispara el aviso estándar de PHP
function registrar_error($mensaje, $tipo = E_USER_WARNING, $archivoLog = "errores.log") {
    $linea = "[" . date("Y-m-d H:i:s") . "] (" . $tipo . ") " . $mensaje . PHP_EOL;
    file_put_contents(__DIR__ . "/" . $archivoLog, $linea, FILE_APPEND | LOCK_EX);
    trigger_error($mensaje, $tipo);
}

// Limpia entradas del formulario
function limpiar_texto($dato) {
    return htmlspecialchars(trim(stripslashes($dato)), ENT_QUOTES, "UTF-8");
}

// Valida bote (> 0) y mínimo 4 jugadores con nombre
function validar_partida($jugadores, $bote) {
    if (!is_numeric($bote) || (float)$bote <= 0) {
        throw new Exception("El bote debe ser un importe mayor que 0.");
    }

    $validos = 0;
    foreach ($jugadores as $nombre) {
        if ($nombre !== "") {
            $validos++;
        }
    }

    if ($validos < 4) {
        throw new Exception("Deben participar al menos 4 jugadores con nombre.");
    }

    $cartasNecesarias = $validos * 4;
    if ($cartasNecesarias > 32) {
        throw new Exception("No hay suficientes cartas en la baraja de 32 para " . $validos . " jugadores.");
    }
}

// Construye la baraja especial de 32 cartas (valores 1, J, K, Q; palos C, D, P, T; copias 1 y 2)
function crear_baraja_especial() {
    $valores = array("1", "J", "K", "Q");
    $palos = array("C", "D", "P", "T");
    $baraja = array();

    foreach ($valores as $valor) {
        foreach ($palos as $palo) {
            for ($copia = 1; $copia <= 2; $copia++) {
                // En el PDF aparece 1D.PNG para la primera copia del As de diamantes
                $codigo = ($valor === "1" && $palo === "D" && $copia === 1)
                    ? "1D"
                    : $valor . $palo . $copia;

                $baraja[] = array(
                    "valor"  => $valor,
                    "palo"   => $palo,
                    "codigo" => $codigo,
                    "imagen" => "images/" . $codigo . ".PNG",
                );
            }
        }
    }

    return $baraja;
}

// Baraja y reparte 4 cartas a cada jugador
function repartir_cartas($nombresJugadores) {
    $baraja = crear_baraja_especial();
    shuffle($baraja);

    $manos = array();
    $indice = 0;

    foreach ($nombresJugadores as $nombre) {
        if ($nombre === "") {
            continue;
        }

        $cartas = array();
        for ($i = 0; $i < 4; $i++) {
            $cartas[] = $baraja[$indice];
            $indice++;
        }

        $manos[] = array(
            "nombre" => $nombre,
            "cartas" => $cartas,
        );
    }

    return $manos;
}

// Evalúa la jugada de 4 cartas según el PDF:
// rango: 4 = Poker, 3 = Trio, 2 = Doble pareja, 1 = Pareja, 0 = Carta alta / nada
function evaluar_mano($cartas) {
    $conteo = array();
    foreach ($cartas as $carta) {
        $v = $carta["valor"];
        if (!isset($conteo[$v])) {
            $conteo[$v] = 0;
        }
        $conteo[$v]++;
    }

    $parejas = 0;
    $trios = 0;
    $pokers = 0;

    foreach ($conteo as $cantidad) {
        if ($cantidad === 4) {
            $pokers++;
        } elseif ($cantidad === 3) {
            $trios++;
        } elseif ($cantidad === 2) {
            $parejas++;
        }
    }

    if ($pokers >= 1) {
        return array("rango" => 4, "nombre" => "Poker");
    }
    if ($trios >= 1) {
        return array("rango" => 3, "nombre" => "Trio");
    }
    if ($parejas >= 2) {
        return array("rango" => 2, "nombre" => "Doble pareja");
    }
    if ($parejas === 1) {
        return array("rango" => 1, "nombre" => "Pareja");
    }

    return array("rango" => 0, "nombre" => "Sin jugada");
}

// Calcula jugadas, ganadores y reparto del bote según reglas del PDF
function resolver_partida($manos, $bote) {
    $evaluadas = array();
    $mejorRango = 0;

    foreach ($manos as $mano) {
        $jugada = evaluar_mano($mano["cartas"]);
        if ($jugada["rango"] > $mejorRango) {
            $mejorRango = $jugada["rango"];
        }

        $evaluadas[] = array(
            "nombre" => $mano["nombre"],
            "cartas" => $mano["cartas"],
            "rango"  => $jugada["rango"],
            "jugada" => $jugada["nombre"],
        );
    }

    $ganadores = array();
    $premioPorGanador = 0;
    $porcentajeRepartido = 0;

    if ($mejorRango > 0) {
        foreach ($evaluadas as $item) {
            if ($item["rango"] === $mejorRango) {
                $ganadores[] = $item["nombre"];
            }
        }

        if ($mejorRango === 4) {
            $porcentajeRepartido = 1.0; // Poker: 100% del bote
        } elseif ($mejorRango === 3) {
            $porcentajeRepartido = 0.7; // Trio: 70% del bote
        } elseif ($mejorRango === 2) {
            $porcentajeRepartido = 0.5; // Doble pareja: 50% del bote
        } else {
            $porcentajeRepartido = 0.0; // Pareja: no se reparte premio
        }

        if (count($ganadores) > 0 && $porcentajeRepartido > 0) {
            $premioPorGanador = ($bote * $porcentajeRepartido) / count($ganadores);
        }
    }

    return array(
        "jugadores"          => $evaluadas,
        "mejor_rango"        => $mejorRango,
        "ganadores"          => $ganadores,
        "premio_por_ganador" => $premioPorGanador,
        "porcentaje"         => (int)($porcentajeRepartido * 100),
    );
}