<?php

function escribirTresNumeros($num1, $num2, $num3) {

    $archivo = fopen("Ejercicio1.txt", "w");

    fwrite($archivo, $num1 ."\n");
    fwrite($archivo, $num2 ."\n");
    fwrite($archivo, $num3 ."\n");

    fclose($archivo);

}

escribirTresNumeros(2, 80, 4);


?>