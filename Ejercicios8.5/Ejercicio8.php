<?php

$ruta = "txt/Ejercicio8.txt";

if($_SERVER["REQUEST_METHOD"] == "GET"){
    $fichero = fopen($ruta, "w");
    fclose($fichero);
}

$terminado = false;

if ($_SERVER["REQUEST_METHOS"] == "POST") {
    $linea = trim($_POST["linea"] ?? "");

    if (isset($_POST["agregar"]) || isset($_POST["terminar"])) {
        if ($linea != "") {
            $fichero = fopen($ruta, "a");
            fwrite($fichero, $linea . "\n");
            fclose($fichero);
        }
    }

    if (isset($_POST["terminar"])) {
        $terminado = true;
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

    <h1>Ejercicio 8</h1>

    <?php if (!terminado) {?>

    <form method="POST">
        Escriba aqui:
        <input type="text" alt="" required>
        <br><br>
        <button>Terminar</button>
    </form>

    <?php } else { ?>
    
    <h2>Contenido del fichero:</h2>

    <?php

    $fichero = fopen($ruta, "r");

    while(!feof($fichero)) {
        $contenido = fgets($fichero);

        if($contenido !== false){
            echo htmlspecialchars($contenido) . "<br>";
        }
    }

    fclose($fichero);

    <?php } ?>

</body>
</html>