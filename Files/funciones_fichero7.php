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

function asegurar_carpeta_destino($rutaArchivoDestino, &$error) {
    $carpeta = dirname($rutaArchivoDestino);

    if ($carpeta === "" || $carpeta === "." || is_dir($carpeta)) {
        return true;
    }

    if (!@mkdir($carpeta, 0777, true) && !is_dir($carpeta)) {
        $error = "No se pudo crear la carpeta de destino: " . $carpeta;
        registrar_error($error, E_USER_WARNING);
        return false;
    }

    return true;
}

function ejecutar_operacion_fichero($origen, $destino, $operacion, &$error) {
    $error = "";

    if ($origen === "") {
        $error = "Debes indicar el fichero origen.";
        registrar_error($error, E_USER_NOTICE);
        return "";
    }

    if (!file_exists($origen) || is_dir($origen)) {
        $error = "El fichero origen no existe: " . $origen;
        registrar_error($error, E_USER_WARNING);
        return "";
    }

    if ($operacion === "borrar") {
        if (!@unlink($origen)) {
            $error = "No se pudo borrar el fichero origen.";
            registrar_error($error, E_USER_WARNING);
            return "";
        }
        return "Fichero borrado correctamente.";
    }

    if ($destino === "") {
        $error = "Debes indicar el fichero destino.";
        registrar_error($error, E_USER_NOTICE);
        return "";
    }

    if (!asegurar_carpeta_destino($destino, $error)) {
        return "";
    }

    if ($operacion === "copiar") {
        if (!@copy($origen, $destino)) {
            $error = "No se pudo copiar el fichero.";
            registrar_error($error, E_USER_WARNING);
            return "";
        }
        return "Fichero copiado correctamente.";
    }

    if ($operacion === "renombrar") {
        if (!@rename($origen, $destino)) {
            $error = "No se pudo renombrar o mover el fichero.";
            registrar_error($error, E_USER_WARNING);
            return "";
        }
        return "Fichero renombrado correctamente.";
    }

    $error = "Operación no válida.";
    registrar_error($error, E_USER_NOTICE);
    return "";
}