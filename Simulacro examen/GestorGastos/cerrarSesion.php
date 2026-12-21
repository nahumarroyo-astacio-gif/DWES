<?php

    session_start();

    //Comprobamos si se ha pulsado el botón cerrar sesión
    if(isset($_POST["cerrar"])){

        //Eliminamos las variables de sesión
        session_unset();

        //Destruimos la sesión
        session_destroy();

        //Redirigimos al index
        header("Location: index.php");
        exit();
    }

?>