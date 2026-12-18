<?php

    require_once __DIR__ . "/zona.php";
    session_start();

    if (!isset($_SESSION["zonas"])) {
        $_SESSION["zonas"] = [
            new Zona("Principal", 100, 20),
            new Zona("Compra-venta", 200, 35),
            new Zona("VIP", 25, 50)
        ];
    }

    $mensaje = "";

    if (isset($_POST["vender"])) {
        $zonaSeleccionada = $_POST["zona"];
        $cantidad = (int) $_POST["cantidad"];

        if (isset($_SESSION["zonas"][$zonaSeleccionada])) {
            $zona = $_SESSION["zonas"][$zonaSeleccionada];

            if ($zona->vender($cantidad)) {
                $mensaje = "Venta realizada correctamente";
            }else {
                $mensaje = "Error: no hay suficientes entradas o la cantidad no es válida";
            }
        }
    }

    $totalIngresos = 0;

    foreach ($_SESSION["zonas"] as $zona) {
        $totalIngresos += $zona->getIngresos();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 8</title>
</head>
<body>
    
    <h1>Venta de entradas</h1>

    <h2>Información de las zonas</h2>

    <?php foreach ($_SESSION["zonas"] as $indice => $zona) { ?>
        <h3><?php echo $zona->getNombre(); ?></h3>
    
        <p>Entradas Disponibles:
        <?php echo $zona->getEntradasDisponibles(); ?>
        </p>

        <p>Precio:
            <?php echo $zona->getPrecio(); ?>
        </p>
    <?php } ?>

    <hr>

    <h2>Comprar entradas</h2>

    <form method="POST">

    <label>Selecciona una zona:</label>

    <select name="zona">

    <?php foreach ($_SESSION["zonas"] as $indice => $zona) { ?>
        <option value="<?php echo $indice; ?>">
            <?php echo $zona->getNombre(); ?>
        </option>
    <?php } ?> 

</select>

<br><br>

<label>Cantidad de entradas:</label>

<input type="number" name="cantidad" min="1" required>

<br><br>

<input type="submit" name="vender" value="Vender entradas">

</form>

<p>
    <?php echo $mensaje; ?>
</p>

<hr>

<h2>Ingresos totales</h2>

<p><?php echo $totalIngresos; ?> €</p>

</body>
</html>