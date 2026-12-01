<?php
session_start();

if(!isset($_SESSION["mascotas"])){
    $_SESSION["mascotas"] = [];
}

$fecha = date("d-m-Y");

if(isset($_POST["anadir"])){
    $nombre = $_POST["nombre"];
    $tipo = $_POST["tipo"];
    $edad = $_POST ["edad"];

    $_SESSION["mascotas"][$nombre] = [
    "tipo" => $tipo,
    "edad" => $edad
    ];
}


if(isset($_POST["grabar"])){
    if (!empty($_SESSION["mascotas"])) {
        $ruta = __DIR__ . "/txt/Ejercicio1.txt";
        $cabecera = "#" .  $fecha . "#";
        $existeFecha = false;

        if (file_exists($ruta)) {
            $archivo = fopen($ruta, "r");

            while(($linea = fgets($archivo)) !== false){
                if(trim($linea) == $cabecera){
                    $existeFecha = true;
                    break;
                }
            }
            fclose($archivo);
        }

    $archivo = fopen($ruta, "a");

    if (!$existeFecha) {
        fwrite($archivo, $cabecera . "\n");
    }

    foreach ($_SESSION["mascotas"] as $nombre => $datos) {
        fwrite(
            $archivo,
            $nombre . "-" . $datos["tipo"] . "-" . $datos["edad"] . "\n"
        );
    }

    fclose($archivo);

    $_SESSION["mascotas"] = [];

    $mensaje = "Mascotas guardadas correctamente";

    }else{
        $mensaje = "No hay mascotas para guardar";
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

    <h1>Clínica veterinaria</h1>
    <h2>Fecha: <?php echo $fecha; ?></h2>
    <h2>Añadir mascota</h2>

    <form method="POST">

        <label>Nombre:</label>
        <input type="text" name="nombre" required>
        <br><br>
        <label>Tipo de animal:</label>
        <input type="text" name="tipo" required>
        <br><br>
        <label>Edad:</label>
        <input type="number" name="edad" min="0" required>
        <br><br>
        <button name="anadir">Añadir mascota</button>
    </form>

    <h2>Mascotas añadidas</h2>
    <table border="1">
        <tr>
            <td>Nombre</td>
            <td>Tipo</td>
            <td>Edad</td>
        </tr>

        <?php foreach ($_SESSION["mascotas"] as $nombre => $datos){ ?>

            <tr>
                <td><?php echo htmlspecialchars($nombre);?></td>
                <td><?php echo htmlspecialchars($datos["tipo"]);?></td>
                <td><?php echo htmlspecialchars($datos["edad"]);?></td>
            </tr>

        <?php } ?>
    </table>

    <br>

    <form method="POST">
        <button name="grabar">Grabar mascotas en fichero</button>
    </form>
    
    <?php
    if(isset($mensaje)){
        echo "<p>" . htmlspecialschars($mensaje) . "</p>";
    }

    ?>
</body>
</html>