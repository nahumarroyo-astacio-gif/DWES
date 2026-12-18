<?php

include_once("emplado.php");
include_once("empladoFijo.php");
include_once("empladoTemporal.php");
session_start();
    
$tipo = $_POST["tipo"] ?? "";
$departamento = $_POST["departamento"];

if ($tipo == "fijo") {
    $departamento
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>index</title>
</head>
<body>

    <h1>Contratacion empleados</h1>
    
    
    
    <form action="index.php" method="POST">

        Nombre:
        <input type="text" name="nombre">
        <br><br>

        Apellidos:
        <input type="text" name="apellido">
        <br><br>
        
        Sueldo:
        <input type="text" name="sueldo">
        <br><br>
        
        Tipo de empleado:
        <select name="tipo">
            <option value="fijo">Fijo</option>
            <option value="temporal">Temporal</option>
        </select>

        <br><br>

        Departamento:
        <input type="text" name="departamento">

        <br><br>

        Fecha fin de Contrato:
        <input type="date" name="fechaFinContrato">

        <br><br>

        <input type="submit" name="enviar" value="Registrar empleado">

    </form>


</body>
</html>