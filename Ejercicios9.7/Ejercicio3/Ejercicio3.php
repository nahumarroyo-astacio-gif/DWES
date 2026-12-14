<?php
    include_once("cubo.php");
    session_start();
    

    if (!isset($_SESSION["cubos"])) {
        $_SESSION["cubos"] = [];
    }

    if (isset($_POST["crear"])) {
        $capacidad = $_POST["capacidad"];
        $contenido = $_POST["contenido"];

        if ($capacidad > 0 && $contenido >= 0 && $contenido <= $capacidad) {
            $cubo = new Cubo($capacidad, $contenido);

            $_SESSION["cubos"][] = $cubo;
        }
    }

    if (isset($_POST["verter"])) {
        $origen = trim($_POST["origen"]);
        $destino = trim($_POST["destino"]);

        if ($origen != $destino) {

            if (isset($_SESSION["cubos"][$origen]) && isset($_SESSION["cubos"][$destino])) {
                $_SESSION["cubos"][$origen]->verter($_SESSION["cubos"][$destino]);
            }
        }
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
</head>
<body>

    <h1>Gestión de cubos</h1>
    
    <h2>Crear cubos</h2>

    <form method="POST">

        Capacidad:
        <input type="number" name="capacidad" min="1" required>

        Contenido inicial:
        <input type="number" name="contenido" min="0" step="any" required>

        <button name="crear">Crear cubo</button>

    </form>

    <hr>

    <h2>Cubos creados</h2>

    <?php
    
    foreach ($_SESSION["cubos"] as $indice => $cubo) {
        echo "<p>";
        echo "Cubo: " . $indice . "<br>";
        echo "Capacidad: " . $cubo->getCapacidad() . " litros<br>";
        echo "Contenido: " . $cubo->getContenido() . " litros";
        echo "</p>";
    }

    ?>

    <hr>

    <h2>Verter contenido</h2>

    <form method="POST">

        Cubo origen:

        <select name="origen">

            <?php
            
            foreach ($_SESSION["cubos"] as $indice => $cubo) {
                echo "<option value='$indice'>Cubo $indice</option>";
            }
            ?>

        </select>

        <br><br>

        Cubo destino:

        <select name="destino">

            <?php
            
            foreach ($_SESSION["cubos"] as $indice => $cubo) {
                echo "<option value='$indice'>Cubo $indice </option>";
            }
            ?>
        </select>

        <br><br>

        <button name="verter">Verter contenido</button>
    </form>


</body>
</html>