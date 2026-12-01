<?php
$archivo = fopen("fichero_apuesta.txt", "r");
if($archivo){
    while(($linea = fgets($archivo)) !== false){
        $linea = trim($linea, "\r\n#");

        if($linea === "") continue;

        $cachos = explode("##", $linea);
        $cachitos = explode("$", trim($cachos[2], "$"));
            
        $dni = $cachos[0];
        $nombre = $cachos[1];
        $apuestas = $cachitos;
        $saldo = $cachos[3];

        var_dump($cachos);
        var_dump($cachitos);

    }

}
fclose($archivo);

?>