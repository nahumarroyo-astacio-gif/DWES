<?php
    session_start();
    //Comprobamos si se ha cerrado el boton cerrar sesion
    if (isset($_POST["cerrar"])) {
        //eliminamos las variables de sesión
        session_unset();
        //Destruimos la sesion
        session_destroy();

        //Redirigimos al index
        header("Location: index.php");
        exit();
    }

?>