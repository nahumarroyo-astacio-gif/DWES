<?php

    function obtenerArrNum ($ruta){
      
    $archivo = fopen($ruta, "r"); //Anre para leer, "w" abre para escribir, "a" añade contenido al final. Lo crea si no existe

    $numeros = [];

    while (!feof($archivo)) { //significa que todavia no hemos llegado al final del archivo
        $numero = fgets($archivo);
    

        if($numero !== false){
            $numeros[] = (int) $numero;
        }
    }

    fclose($archivo);
    return $numeros;
}

$resultado = obtenerArrNum(__DIR__ . "/txt/Ejercicio3.txt");
print_r($resultado);

?>