<?php

    function escribirTresNumeros ($num1, $num2, $num3){
      
        $archivo = fopen(__DIR__ . "/txt/Ejercicio4.txt", "w");

        fwrite($archivo, $num1 . "\n");
        fwrite($archivo, $num2 . "\n");
        fwrite($archivo, $num3 . "\n");

        fclose($archivo);
    }

    function obtenerSuma ($ruta){
      
          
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

$ruta = __DIR__ . "/txt/Ejercicio4.txt";

escribirTresNumeros(2, 8, 14);

$resultado = obtenerSuma($ruta);

echo "La suma es: " . $resultado . "<br><br>";

$array = obtenerArrNum($ruta);

foreach ($array as $numero) {
    echo $numero . "<br>";
}

?>