<?php
    session_start();

    //Comprobamos si el usuario ya ha iniciado sesión
    if(isset($_SESSION["usuario"])){
        //Lo redirigimos a la página principal
        header("Location: principal.php");
        exit();
    }

    //Comprobamos si se ha pulsado el botón de iniciar sesión
    if(isset($_POST["login"])){
        //Recogemos el usuario
        $usuario = $_POST["usuario"];

        //Recogemos la contraseña
        $password = $_POST["password"];

        //abrimos el archivo en modo lectura
        $archivo = fopen("usuarios.dat", "r");

        //Al principio suponemos que el usuario no existe
        $existe = false;

        //Leemos una linea mientras queden datos en el archivo
        while(($linea = fgets($archivo)) !== false){
            //Separamos el usuario y la contraseña por ;
            //Explode convierte la linea en un array
            $datos = explode(";", $linea);

            //Comprobamos si el usuario y la contraseña coinciden
            if($usuario == $datos[0] && $password == trim($datos[1])){
                //El usuario existe
                $existe = true;
            }
        }
        fclose($archivo);

        //Comprobamos si el usuario existe
        if($existe == true){
            //Comprobamos si ha marcado recordar contraseña
            if(isset($_POST["recordar"])){

                //Guardamos el usuario durante un mes
                setcookie("usuario", $usuario, time() + 2592000);

                //Guardamos la contraseña durante un mes
                setcookie("password", $password, time() + 2592000);
            }else{
                //Borramos la cookie del usuario
                setcookie("usuario", "", time() - 3600);

                //Borramos la cookie de la contraseña
                setcookie("password", "", time() - 3600);
            }

            //Guardamos el usuario en la sesión
            $_SESSION["usuario"] = $usuario;

            header("Location: principal.php");
            exit();
        }else{
            //Mostramos un mensaje de error
            echo "Usuario o contraseña incorrectos";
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

    <h1>MASQUENOTAS</h1>
    <h2>Tus notas siempre accesibles en cualquier lugar</h2>

    <hr>

    <p><strong>Inicio de sesión para acceder a su panel de notas</strong></p>

    <form action="index.php" method="POST">

        <label>USUARIO:</label>
        <!-- Buscamos la cookie y con ?? comprobamos si existe un valor, si no existe devuelve '' -->
        <input type="text" name="usuario" value="<?php echo htmlspecialchars($_COOKIE['usuario'] ?? ''); ?>" required> 

        <br><br>
        
        <!-- Buscamos la cookie y con ?? comprobamos si existe un valor, si no existe devuelve '' -->
        <label>CONTRASEÑA:</label>
        <input type="password" name="password" value="<?php echo htmlspecialchars($_COOKIE['password'] ?? ''); ?>" required>

        <br><br>

        <input type="checkbox" name="recordar">
        <label>Recordar contraseña:</label>
        
        <br><br>
        <input type="submit" name="login" value="ACEPTAR">
        <hr>
    
    </form>

    <p><strong>¿Todavía no tienes cuenta? Regístrate, es gratis</strong></p>
   
    <form action="registrar.php" method="GET">
        <input type="submit" value="REGISTRAR">
    </form>

    <hr>

    

    
</body>
</html>