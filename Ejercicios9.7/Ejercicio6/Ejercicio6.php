<?php

include_once("vehiculo.php");
include_once("bicicleta.php");
include_once("coche.php");
session_start();

if (!isset($_SESSION["vehiculos"])) {
    $_SESSION["vehiculos"] = [];
}

if (isset($_POST["crearBicicleta"])) {
    $tipo = $_POST["tipo"];
    $bicicleta = new Bicicleta($tipo);

    $_SESSION["vehiculos"][] = $bicicleta;
}

if (isset($_POST["crearCoche"])) {
    $marca = $_POST["marca"];
    $modelo = $_POST["modelo"];

    $coche = new Coche($marca, $modelo);
    $_SESSION["vehiculos"][] = $coche;
}

if (isset($_POST["recorrer"])) {
    $indice = $_POST["indice"];
    $km = $_POST["km"];

    $_SESSION["vehiculos"][$indice] -> recorre($km);
}

$vehiculos = $_SESSION["vehiculos"];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 6</title>
</head>
<body>

    <h1>Gestión de vehículos</h1>

    <h2>Vehículos creados: <?php echo count($vehiculos); ?> </h2>

    <h2> Kilometros totales: 
        <?php
        
        $totalkm = 0;
        foreach ($vehiculos as $vehiculo) {
            $totalkm += $vehiculo->getKmRecorridos();
        }

        echo $totalkm;
        ?>
    </h2>

    <hr>

    <h2>Crear bicicleta</h2>

    <form method="POST">

        <label>Tipo:</label>
        <input type="text" name="tipo" required>

        <button name="crearBicicleta">Crear bicicleta</button>
    
    </form>

    <hr>

    <h2>Crear coche</h2>

    <form method="POST">
        <label>Marca:</label>
        <input type="text" name="marca" required>

        <label>Modelo:</label>
        <input type="text" name="modelo" required>

        <button name="crearCoche">Crear coche</button>

    </form>

    <hr>

    <h2>Vehículos registrados</h2>

    <table border="1">

        <tr>
            <th>Tipo</th>
            <th>Información</th>
            <th>Kilómetros</th>
            <th>Añadir Kilómetros</th>
        </tr>

        <?php foreach ($vehiculos as $indice => $vehiculo) { ?>

        <tr>
            <td>
                <?php
                if ($vehiculo instanceof bicicleta) {
                    echo "Bicicleta";
                }else{
                    echo "Coche";
                }
                ?>
            </td>

            <td>
                <?php
                if ($vehiculo instanceof bicicleta) {
                    echo $vehiculo->getTipo();
                }else{
                    echo $vehiculo->getMarca() . " " . $vehiculo->getModelo();
                }
                ?>

            </td>

            <td>
                <?php echo $vehiculo->getKmRecorridos();?> km
            </td>

            <td>
                <form method="POST">
                    <input type="hidden" name="indice" value="<?php echo $indice; ?>">
                    
                    <input type="number" name="km" min="1" required>
                    <button name="recorrer">Añadir km</button>
                </form>
            </td>
        </tr>

        <?php } ?>
    </table>


</body>
</html>