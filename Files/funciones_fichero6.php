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

function obtener_datos_fichero($ruta, &$error) {
    $datos = array();
    $error = "";

    if ($ruta === "") {
        $error = "Debes indicar la ruta o nombre del fichero.";
        registrar_error($error, E_USER_NOTICE);
        return $datos;
    }

    if (!file_exists($ruta)) {
        $error = "El fichero no existe: " . $ruta;
        registrar_error($error, E_USER_WARNING);
        return $datos;
    }

    $tamano = @filesize($ruta);
    $acceso = @fileatime($ruta);
    $modificacion = @filemtime($ruta);

    $ext = strtolower(pathinfo($ruta, PATHINFO_EXTENSION));
    $tipo = $ext !== "" ? strtoupper($ext) : (is_dir($ruta) ? "CARPETA" : "DESCONOCIDO");

    $datos = array(
        "nombre"       => basename($ruta),
        "ruta"         => realpath($ruta) !== false ? realpath($ruta) : $ruta,
        "tamano"       => $tamano !== false ? number_format($tamano, 0, ",", ".") . " bytes" : "No disponible",
        "acceso"       => $acceso !== false ? date("d/m/Y", $acceso) : "No disponible",
        "modificacion" => $modificacion !== false ? date("d/m/Y", $modificacion) : "No disponible",
        "tipo"         => $tipo,
    );

    return $datos;
}