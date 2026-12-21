<?php
    //Comprobamos si se ha pulsado el botón Aceptar
    if(isset($_POST["registrar"])){

        //Recogemos el usuario introducido en el formulario
        $usuario = $_POST["usuario"];
        
        // Recogemos la contraseña introducida en el formulario
        $password = $_POST["password"];
        
        // Abrimos el archivo en modo añadir sin borrar los datos anteriores
        $archivo = fopen("usuarios.dat", "a");

        // Escribimos el usuario y la contraseña separados por ;
        fwrite($archivo, $usuario .";" . $password . "\n");

        //Cerramos archivo
        fclose($archivo);

        // Redirigimos al usuario a index.php
        header("Location: index.php");

        // Detenemos la ejecución del PHP
        exit();
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar</title>
</head>
<body>

    <h1>REGISTRO DE UNA NUEVA CUENTA DE USUARIO</h1>

    <h3>Introduzca los datos para registrar la cuenta</h3>

    <form action="registrar.php" method="POST">

        <label>USUARIO:</label>
        <input type="text" name="usuario" required>

        <br><br>

        <label>CONTRASEÑA:</label>
        <input type="password" name="password" required>

        <br>
        <input type="submit" name="registrar" value="Aceptar">
    </form>

    
    
</body>
</html>