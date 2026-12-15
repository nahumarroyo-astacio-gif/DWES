<?php

    function escribirNumerosmod ($numeros, $modo){
      
        if($modo == "sobreescribir"){
            $tipo = "w";
        }else{
            $tipo = "a";
        }

        $fichero = fopen("Ejercicio5.txt", $tipo);

        foreach ($numeros as $numero) {
            fwrite($fichero, $numero . "\n");
        }

        fclose($fichero);
    }

    function leerContenidoFichero (){
      
    $fichero = fopen("Ejercicio5.txt", "r");

    while(!feof($fichero)){
        echo fgets($fichero) . "<br>";
    }
    fclose($fichero);

    }

    $numeros = array(5, 9, 3, 22);

    echo "<h3>Contenido del fichero: </h3>";
    leerContenidoFichero();
    escribirNumerosmod($numeros, "sobreescribir");

    escribirNumerosmod([33, 11, 16], "ampliar");

?>