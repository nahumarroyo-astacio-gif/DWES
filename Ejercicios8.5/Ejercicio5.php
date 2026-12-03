<?php

    function escribirNumerosmod ($numeros, $modo){
      
        if($modo == "sobreescribir"){
            $tipo = "w";
        }else{
            $tipo = "a";
        }

        $fichero = $fopen("Ejercicio5.txt", $tipo);

        foreach ($numeros as $nuemro) {
            fwrite($fichero, $numero . "\n");
        }

        fclose($fichero);
    }

    $numeros = array(5, 9, 3, 22);

    escribirNumerosmod($numeros, "sobreescribir");

    escribirNumerosmod([33, 11, 16], "ampliar");

?>