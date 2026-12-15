<?php

    function leerContenidoFichero ($ruta){
      
    $fichero = fopen($ruta, "r");

    while (!feof($fichero)) {
        echo fgets($fichero) . "<br>";
    }

    fclose($fichero);
    }

    leerContenidoFichero("txt/Ejercicio6.txt");

?>