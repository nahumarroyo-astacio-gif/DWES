<?php

    function  obtenerSuma($ruta){
      
    $archivo = fopen($ruta, "r");

    $suma = 0;

    while (!feof($archivo)) {
        $numero = fgets($archivo);

        if ($numero !== false) {
            $suma += (int) $numero;
        }
    }

    fclose($archivo);
    return $suma;

    }

    $resultado = obtenerSuma(__DIR__ ."/txt/Ejercicio2.txt");

    echo "La suma de los numeros es: " . $resultado;

?>