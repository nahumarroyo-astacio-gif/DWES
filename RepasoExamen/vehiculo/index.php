<?php

include_once("vehiculo.php");
include_once("coche.php");
include_once("bicicleta.php");

$coche1 = new Coche("Seat", "Ibiza");
$coche2 = new Coche("BMW", "Serie 1");
$bicicleta = new Bicicleta("Montaña");

echo "Marca: " . $coche1->getMarca() . "<br>";
echo "Modelo: " . $coche1->getModelo() . "<br>";

echo "Marca: " . $coche2->getMarca() . "<br>";
echo "Modelo: " . $coche2->getModelo() . "<br>";

echo "tipo: " . $bicicleta->getTipo() . "<br>";

echo "Vehiculos creados: " . vehiculo::getVehiculosCreados() . "<br>";

$coche1->recorre(100);
$coche2->recorre(250);
$bicicleta->recorre(50);

echo "Kilometros de coche 1: " . $coche1->getKmRecorridos() . "<br>";
echo "Kilometros de coche 2: " . $coche2->getKmRecorridos() . "<br>";
echo "Kilometros de bicicleta: " . $bicicleta->getKmRecorridos() . "<br>";

echo "Kilometros totales: " . vehiculo::getKmTotales() . "<br>";

$archivo = fopen("vehiculo.txt", "w");

fwrite($archivo, "Coche: Seat Ibiza - 100 km\n");
fwrite($archivo, "Coche: BWM Serie 1 - 250 km\n");
fwrite($archivo, "Bicicleta: Montaña - 50 km\n");

fclose($archivo);

$archivo = fopen("vehiculo.txt", "r");

while(!feof($archivo)){
    $linea = fgets($archivo);
    if ($linea !== false) {
        echo $linea . "<br>";
    }
}

fclose($archivo);

// AÑADIR INFORMACION SIN BORRAR LO ANTERIOR

$archivo = fopen("vehiculo.txt", "a");

fwrite($archivo, "Nuevo vehiculo añadido al archivo\n");

fclose($archivo);

?>