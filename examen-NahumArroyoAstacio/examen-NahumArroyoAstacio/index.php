<?php
    session_start();

    //Comprobamos si se ha pulsado el boton login
    if(isset($_POST["login"])){
        //Recogemos el usuario
        $usuario = $_POST["usuario"];
        //Recogemos la contraseña
        $password = $_POST["password"];
        $archivo = fopen("usuarios.dat", "r");
        //suponemos que el usuario no existe
        $existe = false;
        
        while (($linea = fgets($archivo)) !== false) {
            //Separamos el usuario y la contraseña con ;
            $datos = explode(";", $linea);
            //Comprobamos si el usuario y contraseña coinciden
            if($usuario == $datos[0] && $password == trim($datos[1])){
                //El usuario existe
                $existe = true;
            }
        }
        fclose($archivo);

        //Comprobamos si el usuario existe
        if ($existe == true) {
            //Guardamos el usuario en la sesion
            $_SESSION["usuario"] = $usuario;
            header("Location: principal.php");
            exit();
        }else{
            //Mostramos mensaje de error
            echo "<p style='color: red;'>Usuario incorrecto</p>";
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index</title>
    <style>
        *{
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Registro a coleccion de videojuegos</h1>
    <hr>
    <p><strong>Inicio de sesión para acceder a su panel de tareas</strong></p>
    <form action="index.php" method="POST">

        <label>USUARIO:</label>
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($_SESSION['usuario'] ?? '');?>" required>
        <br><br>
        <label>CONTRASEÑA:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($_SESSION['password'] ?? ''); ?>" required>
        <br><br>
        <input type="submit" name="login" value="ACEPTAR">
        <hr>
    </form>

    <p><strong>¿Todaía no te has registrado?</strong></p>
    <form action="registrar.php" method="GET">
        <input type="submit" value="REGISTRAR">
    </form>
    
</body>
</html>