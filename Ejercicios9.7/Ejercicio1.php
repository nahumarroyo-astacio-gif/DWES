<?php
include_once("empleado.php");
session_start();

if (!isset($_SESSION["empleados"])) {
    $_SESSION["empleados"] = [];
}

if (isset($_POST["crear"])) {
    $nombre = $_POST["nombre"];
    $sueldo = $_POST["sueldo"];

    $empleado = new Empleado($nombre, $sueldo);

    $_SESSION["empleados"][] = $empleado;
}

if (isset($_POST["guardar"])) {
    $fichero = fopen("empleados.txt", "w");

    foreach ($_SESSION["empleados"] as $empleado) {
        $linea = $empleado->getNombre() . ";" .
        $empleado->getSueldo() . "\n";

        fwrite($fichero, $linea);
    }
    fclose($fichero);
}

if(isset($_POST["cargar"])){
    
    $_SESSION["empleados"] = [];

    if (file_exists("empleados.txt")){

    $fichero  = fopen("empleados.txt", "r");

        while (!feof($fichero)) {
            $linea = fgets($fichero);

            if($linea !== false && trim($linea) != ""){
                $datos = explode(";", trim($linea));

                $empleado = new Empleado($datos[0], $datos[1]);

                $_SESSION["empleados"][] = $empleado;
            }
        }
        fclose($fichero);

        echo "Empleados cargados correctamente";
    } else{
        echo "No existe el fichero empleados.txt";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
</head>
<body>

<h1>Gestión de empleados</h1>

<h2>Crear empleados</h2>

<form method="POST">

    <label>Nombre: </label>
    <input type="text" name="nombre" required>

    <label>Sueldo: </label>
    <input type="number" name="sueldo" required>

    <button name="crear">Crear empleado</button>
</form>

<hr>

<form method="POST" action="listado.php">
    <button>Listado de empleados</button>
</form>

<form method="POST">
    <button name="guardar">Guardar empleado en fichero</button>
</form>

<form method="POST">
    <button name="cargar">Cargar empleados del fichero</button>
</form>
    
</body>
</html>