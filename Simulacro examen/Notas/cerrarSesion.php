<?php

session_start();

//Destruimos la sesion
session_destroy();

//Volvemos al login
header("Location: index.php");
exit();
?>