<?php
  
    session_start();

    if(isset($_SESSION["usuario"])){
        header("Location: principal.php");
        exit();
    }

    //Comprobamos si se ha pulsado el boton login
    if (isset($_POST["login"])) {
        //Recogemos usuario
        $usuario = $_POST["usuario"];
        //Recodemos password
        $password = $_POST["password"];
        //Abrimos el archivo modo lectura
        $archivo = fopen("usuarios.dat", "r");
        //Suponemos que el usuario no existe
        $existe = false;

       while(($linea = fgets($archivo)) !== false){
            //Separamos usuario y contraseña con ;
            $datos = explode(";", $linea);
            //Comprobamos si usuario y contraseña coinciden
            if ($usuario == $datos[0] && $password == trim($datos[1])) {
                //El usuario existe
                $existe = true;
            }
       }
       fclose($archivo);

       //Comprobamos si el usuario existe
        if($existe == true){
            //Comprobamos si ha marcado recordar contraseña
            if (isset($_POST["recordar"])) {
                
            //Guardamos el usuario un mes
            setcookie("usuario", $usuario, time() +2592000);

            //Guardamos la contraseña un mes
            setcookie("password", $password, time() +2592000);
            }else{
                //Borramos cookie del usuario
                setcookie("usuario", "", time() - 3600);
                //Borramos cookie contraseña
                setcookie("password", "", time() - 3600);
            }
            // Guardamos el usuario en la sesion
            $_SESSION["usuario"] = $usuario;
            header("Location: principal.php");
            exit();
        }else{
            //Mostramos mensaje de error
            echo "<p style='color: red;'>Usuario o contraseña incorrectos </p>";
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

    <h1>Registro a gestor de tareas</h1>
    <hr>
    <p><strong>Inicio de sesión para acceder a su panel de tareas</strong></p>
    
    <form action="index.php" method="POST">

        <label>USUARIO:</label>
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($_COOKIE['usuario'] ?? ''); ?>" required>

        <br></br>

        <label>CONTRASEÑA</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($_COOKIE['password'] ?? ''); ?>" required>

        <br><br>

        <input type="checkbox" name="recordar">
        <label>Recordar contraseña</label>

        <br><br>

        <input type="submit" name="login" value="ACEPTAR">

        <hr>

    </form>

    <p><strong>¿Todavia no te has registrado?</strong></p>

    <form action="registrar.php" method="GET">
        <input type="submit" value="REGISTRAR">
    </form>

</body>
</html>