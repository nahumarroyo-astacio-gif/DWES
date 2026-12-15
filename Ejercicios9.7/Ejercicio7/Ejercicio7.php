<?php

include_once("dadoPoker.php");
session_start();

if(!isset($_SESSION["dados"])){
    $_SESSION["dados"] = [];

    for ($i=0; $i < 5; $i++) { 
        $_SESSION["dados"][$i] = new dadoPoker();
    }
}

if(isset($_POST["tirar"]) && isset($_POST["dados"])){
    foreach ($_POST["dados"] as $numero) {
        $_SESSION["dados"][$numero]->tira();
    }
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 7</title>
</head>
<body>

    <h1>Cubilete de dados de poker</h1>

    <form method="POST">
        <?php
            foreach ($_SESSION["dados"] as $indice => $dado) {
                echo "<p>";
                echo "Dado " . ($indice + 1) . ": ";
                echo $dado->nombreFigura();
                echo "<input type='checkbox' name= 'dados[]' value='$indice' checked>";
                echo "</p>";
            }    
        ?>

        <input type="submit" name="tirar" value="Tirar dados">
    </form>

    <h2>
        Tiradas totales: 
         <?php echo dadoPoker::getTiradasTotales(); ?>  <!-- numero total de tiradas entre todos los dados -->
    </h2>
    
</body>
</html>