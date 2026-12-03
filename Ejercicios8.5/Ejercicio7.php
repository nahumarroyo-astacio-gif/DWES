<?php

    function escribirNumerosMod ($numeros, $sobreescribir = false){
      
    if ($sobreescribir) {
        $modo = "w";  //Sobreescribir = true, w elimina el codigo anterior del fichero y empieza a escribir
    } else{
        $modo = "a"; //mantiene contenido anterior
    }

    $fichero = fopen("Ejercicio7.txt", $modo);

    foreach ($numeros as $numero) {  //Recorre todos los elementos del array
        fwrite($fichero, $numero . "\n");  
    }

    fclose($fichero);

    }

    function leerContenidoFichero (){
      
    $fichero = fopen("Ejercicio7.txt", "r");

    while (!feof($fichero)) { // feof comprueba si hemos llegado al final del fichero
        echo fgets($fichero) . "<br>"; //fgets lee una linea del fichero
    }

    fclose($fichero);

    }

    escribirNumerosMod([2, 8, 14], true);

    echo "<h3>Primer contenido: </h3>";
    leerContenidoFichero();

    escribirNumerosMod([33, 11, 16], false);
    echo "<h3>Contenido ampliado: </h3>";
    leerContenidoFichero();

    escribirNumerosMod([4, 99, 12], true);
    echo "<h3>Contenido sobrescrito: </h3>";
    leerContenidoFichero();

?>