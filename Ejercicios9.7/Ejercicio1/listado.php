<?php
include_once("empleado.php");
session_start();

if (isset($_POST["subir"]) && $_POST["subir"] !== "") {

    $posicion = $_POST["subir"];

    if (isset($_SESSION["empleados"][$posicion])) {

        $_SESSION["empleados"][$posicion]->setSueldo(
            $_SESSION["empleados"][$posicion]->getSueldo() + 100
        );

    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado</title>
</head>
<body>

    <h1>Listado de empleados</h1>

    <?php
    
    if (isset($_SESSION["empleados"])) {
        foreach ($_SESSION["empleados"] as $indice => $empleado) {
            echo "<p>";
            echo "Nombre: " . htmlspecialchars($empleado->getNombre());
            echo " | sueldo: " . $empleado->getSueldo() . " €";
            echo "<p>";

            echo '<form method="POST">';
            echo "<button name='subir' value='" . $indice . "'>";
            echo "Añadir 100€";
            echo "</button>";
            echo "</form>";
        }
    }

    ?>

    <br>
    <a href="Ejercicio1.php">Volver al inicio</a>
    
</body>
</html>