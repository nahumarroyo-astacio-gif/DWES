<?php

//Comprobamos si se ha pulsado el botón aceptar
if (isset($_POST["registrar"])) {
    //Recogemos el usuario
    $usuario = $_POST["usuario"];
    //Recogemos la contraseña
    $password = $_POST["password"];
    //Recogemos repetir contraseña
    $repetirPassword = $_POST["repetirPassword"];

    if ($password === $repetirPassword) {
        //Suponemos que el usuario no existe
        $existe = false;

        if (file_exists("usuarios.dat")) {
            //Abrimos el archivo en modo lectura
            $archivo = fopen("usuarios.dat", "r");
            while (($linea = fgets($archivo)) !== false) {
                //Separamos usuario y contraseña
                $datos = explode(";", $linea);
                //Comprobamos si el usuario ya existe
                if($usuario == $datos[0]){
                    $existe = true;
                    break;
                }
            }
            //Cerramos el fichero
            fclose($archivo);
        }

        if ($existe == false) {
            //Abrimos archivo modo añadir sin borrar
            $archivo = fopen("usuarios.dat", "a");
            //Escribimos nombre y contraseña separados por ;
            fwrite($archivo, $usuario . ";" . $password . "\n");
            //Cerramos archivo
            fclose($archivo);
            header("Location: index.php");
            exit();
        }else{
            echo "<p style='color: red;'>El usuario ya existe</p>";
        }
    }else{
        echo "<p style='color: red;'>Las contraseñas no son iguales</p>";
    }

    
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

    <h1>Registro de usuarios</h1>
    <hr>
    <form action="registrar.php" method="POST">

        <label>USUARIO:</label>
        <input type="text" name="usuario" required>
        <br><br>
        <label>CONTRASEÑA:</label>
        <input type="password" name="password" required>
        <br><br>
        <label>REPETIR CONTRASEÑA:</label>
        <input type="password" name="repetirPassword" required>
        <br><br>
        <hr>
        <input type="submit" name="registrar" value="ACEPTAR">
    </form>
</body>
</html>